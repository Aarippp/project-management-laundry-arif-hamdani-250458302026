<?php

namespace App\Livewire\Components\Customers;

use Livewire\Component;
use App\Models\Customer;
use Livewire\Attributes\On;

class Modalform extends Component
{
    public $modalFormData = false;

    public $name;
    public $email;
    public $phone_number;
    public $address;

    public $id;
    public $update_data = false;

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

    #[On('edit-modal')]
    public function editModal($id)
    {
        $this->modalFormData = true;
        $this->id = $id;               // $this disini nyambung ke public $id yg di get di function ini
        $this->update_data = true;

        $customer = Customer::find($id);
        $this->name = $customer->name;                  // $this disini nyambung ke public $name; di atas
        $this->email = $customer->email;                // $this disini nyambung ke public $email; di atas
        $this->phone_number = $customer->phone_number;  // $this disini nyambung ke public $phone_number; di atas
        $this->address = $customer->address;            // $this disini nyambung ke public $address; di atas
    }

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email:rfc,dns',
            'phone_number' => 'required|numeric',
            'address' => 'required|string'

        ]);

        if ($this->update_data) {                       // dsini klo update_data = true, maka dia bakal update datanya, dan sebaliknya
            $customer = Customer::find($this->id);
            $customer->update([
                'name' => $this->name,
                'email' => $this->email,
                'phone_number' => $this->phone_number,
                'address' => $this->address
            ]);
            $this->dispatch('success', massage: ' Customer update successfully');
            $this->reset();
        } else {

            $customer = Customer::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone_number' => $this->phone_number,
                'address' => $this->address
            ]);
            $this->closeModal();
            $this->dispatch('success', massage: ' Customer created successfully');
            $this->reset();
        }
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.components.customers.modalform');
    }
}