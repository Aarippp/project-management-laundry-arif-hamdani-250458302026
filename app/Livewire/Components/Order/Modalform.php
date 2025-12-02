<?php

namespace App\Livewire\Components\Order;

use App\Models\Order;
use App\Models\Service;
use Livewire\Component;
use App\Models\Customer;
use App\Models\OrderDetail;
use Livewire\Attributes\On;

class Modalform extends Component
{

    public $modalFormData = false;
    public $id;
    public $update_data = false;

    public $customer;
    public $service;
    public $weight = 0;
    public $amount = 0;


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

    public function getCustomers() 
    {
        return Customer::all();
    }

    public function getService()
    {
        return Service::all();
    }

    public function save()                          //save
    {
        $this->validate([
            'customer' => 'required',
            'service' => 'required',
            'weight' => 'required',
        ]);

        if($this->update_data){

            $order = Order::find($this->id);
            $order->update([
                'customer_id' => $this->customer, // ini isinya id 
                'total_amount' => $this->amount,
            ]);

            $order->detail->update([
                'service_id' => $this->service, // ini isinya id
                'weight' => $this->weight,
                'subtotal' => $this->amount
            ]);
            $this->reset();
            $this->dispatch('success', massage: ' Order updated successfully');
            $this->closeModal();
            

        } else {
            $order = Order::create([
                'customer_id' => $this->customer,
                'total_amount' => $this->amount,
            ]);

            OrderDetail::create([
                'order_id' => $order->id,
                'service_id' => $this->service,
                'weight' => $this->weight,
                'subtotal' => $this->amount

            ]);
            $this->reset();
            $this->dispatch('success', massage: ' Order created successfully');
            $this->closeModal();
        }
    }

     #[On('edit-modal')]
    public function editModal($id)                  //edit
    {
        $this->id = $id;
        $this->update_data = true;
        $this->modalFormData = true;  

        $order = Order::find($this->id);
        $this->customer = $order->customer_id;
        $this->service = $order->detail->service_id;
        $this->weight = $order->detail->weight;
        $this->amount = $order->total_amount; 
    }

    public function render()
    {
        if($this->service && $this->weight){
            $service = Service::find($this->service);
            $this->amount = $this->weight * $service->price ;
        }
        

        return view('livewire.components.order.modalform', [
            'customers' => $this->getCustomers(), // ini buat ambil data customer
            'services' => $this->getService(), // ini buat ambil data service 
        ]);
    }
}
