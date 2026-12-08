<?php

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;

new class extends Component {
    public Category $category;

    public Product $product;

    public function mount(int $id)
    {
        $this->category = Category::find($id);
    }
};
?>

<div>
    {{-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger --}}
    <div class="grid lg:grid-cols-4 grid-cols-2 gap-4">
        @foreach ($this->category->products as $product)
        <x-product-card :$product />
        @endforeach
    </div>
</div>