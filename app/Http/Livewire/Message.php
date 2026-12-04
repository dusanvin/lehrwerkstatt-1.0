<?php

namespace App\Http\Livewire;

use App\Models\User;
use Livewire\Component;

class Message extends Component
{
    public string $search = '';

    // Fügen Sie hier ihre Empfänger hinzu
    public string $receivers = '';

    public mixed $receiverids = null;

    public function render()
    {
        $users = $this->search === ''
            ? User::where('vorname', '')->get()
            : User::where('vorname', 'like', '%' . $this->search . '%')->get();

        return view('livewire.message', [
            'users' => $users,
        ]);
    }
}