<?php

namespace App\Livewire\Components\User;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Hash;
use Termwind\Components\Hr;

class Modalform extends Component
{

    public $modalFormData = false;
    public $id;
    public $update_data = false;

    public $name;
    public $email;
    public $password;
    
    #[On('open-modal')]
    public function openModal()
    {
        $this->modalFormData = true;
    }


    public function closeModal()
    {
        $this->modalFormData = false;
        $this->reset();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email:rfc,dns',
        ]);

        if($this->update_data){
            $user = User::find($this->id);
            $user->name = $this->name;
            $user->email = $this->email;
            if($this->password){
                $user->password = Hash::make($this->password);
            }
            $user->save();

            $this->dispatch('success', massage: ' User update successfully');
            $this->reset();

        } else {
            $this->validate([
                'password' => 'required',
            ]);

            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password)
            ]);

            $this->reset();
            $this->closeModal();
            $this->dispatch('success', massage: ' User created successfully');
        }

        
    }

    #[On('edit-modal')]
    public function editModal($id)
    {
        $this->modalFormData = true;
        $this->update_data = true;
        $this->id = $id;
        $user = User::find($id);
        $this->name = $user->name;
        $this->email = $user->email;
        

        $user->save();
    }


    public function render()
    {
        return view('livewire.components.user.modalform');
    }
}
