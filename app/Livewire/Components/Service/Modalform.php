<?php

namespace App\Livewire\Components\Service;

use App\Models\Service;
use Livewire\Component;
use Livewire\Attributes\On;

class Modalform extends Component
{
    public $modalFormData = false;

    public $name;
    public $price;
    public $description;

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

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
        ]);

        if ($this->update_data){
            $service = Service::find($this->id);
            $service->update([
                'name' => $this->name,
                'price' => $this->price,
                'description' => $this->description
            ]);
            $this->dispatch('success', massage: ' Service update successfully');
            $this->reset();
        } else {
                Service::create([
                'name' => $this->name,
                'price' => $this->price,
                'description' => $this->description
            ]);
            $this->dispatch('success', massage: ' Service created successfully');
            $this->reset();
        }

    }

    #[On('edit-modal')]
    public function edit($id)
    {
        $this->modalFormData = true;
        $this->id = $id;    
        $this->update_data = true;
        
        $service = Service::find($id);
        $this->name = $service->name;  
        $this->price = $service->price;
        $this->description = $service->description;                
             
    }



    public function render()
    {
        return view('livewire.components.service.modalform');
    }
}
