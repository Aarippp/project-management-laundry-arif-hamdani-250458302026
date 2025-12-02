<?php

namespace App\Livewire\Components\Order;

use App\Models\Order;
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

        // $order = Order::find($id);    // ini buat select jv script
        // $this->dispatch('value', [
        //     'customer' => $order->customer_id,
        //     'service' => $order->detail->service_id,
        // ]);
    }

    public function changeStatus($id)
    {
        $this->dispatch('open-modal-change', $id);
    }


    public function getItems()
    {
        return Order::whereRelation('customer', 'name', 'like', '%' . $this->search . '%') // ini buat search (jangan lupa buat public $search; di atas)
                        ->orderBy('created_at', 'desc') // urutkan data berdasarkan waktu pembuatan (created_at) dari yang terbaru ke yang terlama.
                        ->paginate(10); // ini buat pagination
    }

    /**
     * Redirect to the order print page with the given id.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function print($id)
    {
        $this->redirectRoute('order.print', $id);
    }
    public function render()
    {
        return view('livewire.components.order.table', [
            'orders' => $this->getItems(),
        ]);
    }
}
