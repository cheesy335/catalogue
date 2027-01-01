<?php

use Livewire\Component;

new class extends Component
{
    public $count = 0;

    public function increase()
    {
        $this->count++;
    }
    public function decrease()
    {
        $this->count--;
    }
};
?>

<div>
    {{-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Maria Skłodowska-Curie --}}
    <button wire:click='decrease'>Decrease</button>
    <button>{{ $count }}</button>
    <button wire:click='increase'>Increase</button>
</div>
