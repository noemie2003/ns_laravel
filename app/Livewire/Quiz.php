<?php

namespace App\Livewire;

use Livewire\Component;

class Quiz extends Component
{
      public $todos = [];
    public $abc = 'Todo List';


    public $todo = '';
    public function addTodo()
    {
        $this->todos[] = $this->todo;
        $this->reset('todo');
    }
    public function removeTodo($index)
    {
        unset($this->todos[$index]);
        $this->todos = array_values($this->todos);    
    }
    public function render()
    {
        return view('livewire.quiz');
    }
}
