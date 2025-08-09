<div>
<input type="text" class="p-2 rounded-md bg-gray-800 text-teal-200" wire:keydown.enter="addTodo" placeholder="Add a new Todo....'" wire:model="todo">
<button class="p-2 bg-teal-600 rounded-md text-white" wire:click="addTodo">Add Todo</button>
{{ $abc}}
<ul>
    @foreach($todos as $todo)
        @if(!empty(trim($todo)))
            <li class="p-2 text-teal-200 font-bold">{{ $todo }}</li>
        @endif
    @endforeach
</ul>
</div>



