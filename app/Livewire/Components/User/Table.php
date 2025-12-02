<?php

namespace App\Livewire\Components\User;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class Table extends Component
{

    use WithPagination, WithoutUrlPagination ;

    public $search; // ini buat search PENTING

    public function openModal()
    {
        $this->dispatch('open-modal'); // dispatch ini buat ngehubungin function dari app/livewire/Components/Customers/Table.php
    }

    public function edit($id)
    {
        $this->dispatch('edit-modal', $id); 
    }

    public function changeStatus($id)
    {
        $this->dispatch('open-modal-change', $id);
    }

    #[On('success')] // pake ini klo misalnya pake dispatch 
    public function massageSuccess($massage)
    {
        $this->resetPage(); // ini buat reset page klo ada data baru yg masuk maka dia bakal ulang ke page awal
        session()->flash('success', $massage);
    }

    public function getItems()
    {
        return User::where('name', 'like', '%' . $this->search . '%') // ini buat search (jangan lupa buat public $search; di atas)
                        ->orderBy('created_at', 'desc') // urutkan data berdasarkan waktu pembuatan (created_at) dari yang terbaru ke yang terlama.
                        ->paginate(10); // ini buat pagination
    }
    

    public function render()
    {
        return view('livewire.components.user.table', [
            'users' => $this->getItems(),
        ]);
    }
}
