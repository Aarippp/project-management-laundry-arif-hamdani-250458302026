<?php

namespace App\Livewire\Components\Service;

use App\Models\Service;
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

    #[On('success')] // pake ini klo misalnya pake dispatch 
    public function massageSuccess($massage)
    {
        $this->resetPage(); // ini buat reset page klo ada data baru yg masuk maka dia bakal ulang ke page awal
        session()->flash('success', $massage);
    }

    public function edit($id)
    {
        $this->dispatch('edit-modal', $id);
    }

    


    // ini buat setting fitur search dan pagination
    public function getItems()
    {
        return Service::where('name', 'like', '%' . $this->search . '%') // ini buat search (jangan lupa buat public $search; di atas)
                        ->orderBy('created_at', 'desc') // urutkan data berdasarkan waktu pembuatan (created_at) dari yang terbaru ke yang terlama.
                        ->paginate(10); // ini buat pagination
    }


    public function render()
    {
        return view('livewire.components.service.table', [
            'services' => $this->getItems()
        ]);
    }
}
