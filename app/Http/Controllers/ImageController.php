<?php

namespace App\Http\Controllers;

use App\Models\ImageFile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Geometry\Position;
use Throwable;

class ImageController extends Controller
{
    public function index()
    {
    }

    public function store(Request $request)
    {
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

            $filename = $request->file('image')->store('imgs');

            $fullPath = Storage::path($filename);

            $manager = new ImageManager(new Driver());
            $img = $manager->read($fullPath);
            $img->coverDown(300, 300, Position::Center);
            $img->save($fullPath);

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

            if (!empty($filename) && Storage::exists($filename)) {
                Storage::delete($filename);
            }

            return back()->withErrors(['image' => $errorMessage]);
        }
    }

    public function show(Request $request, $user_id)
    {
        $user = User::findOrFail($user_id);

        if (!$user->image || !$user->image->filename) {
            abort(404);
        }

        $filename = $user->image->filename;

        if (!Storage::exists($filename)) {
            abort(404);
        }

        return response()->file(Storage::path($filename));
    }

    public function destroy($user_id)
    {
        $user = User::findOrFail($user_id);

        if ($user->image && $user->image->filename) {
            $filename = $user->image->filename;
            Storage::delete($filename);
            ImageFile::where('filename', $filename)->delete();
        }

        session()->flash('success', 'true');

        return back();
    }
}