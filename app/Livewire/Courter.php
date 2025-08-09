<?php

namespace App\Livewire;

use Livewire\Component;
class Courter extends Component
{
    public $count = 0;
    public function increment(){
        $this->count++;

    }
    public function decrement(){
        if($this->count <= 0){
            return;
        }
        $this->count--;
    }
    public function render()
    {
        return view('Livewire.courter');
    }
}
