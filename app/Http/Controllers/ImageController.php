<?php

namespace App\Http\Controllers;

use App\Models\ImageFile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Facades\Image;
use Throwable;

class ImageController extends Controller
{

    public function index() { 

    }

    public function store(Request $request) {

        $errorMessage = 'Das Profilbild konnte nicht hochgeladen werden. Bitte prüfen Sie Ihre Auswahl und versuchen Sie es erneut.';
        $filename = null;

        try {
            $user = $request->user();

            if (!$user) {
                return back()->withErrors(['image' => $errorMessage]);
            }

            $oldFilename = $user->image->filename ?? null;

            $request->validate([
                'image' => [
                    'required',
                    'image',
                    'max:20480',
                    Rule::dimensions()->minWidth(300)->minHeight(300),
                ],
            ]);

            $filename = $request->file('image')->store('user');

            $img = Image::make(storage_path('app/' . $filename));
            $img->fit(300, 300, function ($constraint) {
                $constraint->upsize();
            }, 'center');
            $img->save(storage_path('app/' . $filename));

            ImageFile::updateOrCreate(
                ['user_id' => $user->id],
                ['filename' => $filename]
            );

            if ($oldFilename && $oldFilename !== $filename) {
                Storage::delete($oldFilename);
            }

            session()->flash('success', 'true');

            return redirect()->route('profile.account');
        } catch (ValidationException $e) {
            return back()->withErrors(['image' => $errorMessage]);
        } catch (Throwable $e) {
            Log::error('Profilbild-Upload fehlgeschlagen: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            // Remove file created in failed request
            if (!empty($filename) && Storage::exists($filename)) {
                Storage::delete($filename);
            }

            return back()->withErrors(['image' => $errorMessage]);
        }
    }

    public function show(Request $request, $user_id) {
        $user = User::find($user_id);
        //return Storage::download($user->image->filename); //FUNKTIONIERT
        $path = storage_path('app/'.$user->image->filename);
        return response()->file($path);
    }

    public function destroy($user_id) {
        $user = User::find($user_id);
        Storage::delete($user->image->filename);
        ImageFile::where('filename', $user->image->filename)->delete();
        session()->flash('success', 'true');
        return back();
    }
}
