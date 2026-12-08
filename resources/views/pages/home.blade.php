<?php

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;

new class extends Component
{
    public function categories()
    {
        return Category::all();
    }

    public function products()
    {
        return Product::latest()->get();
    }
};
?>

<div>
    {{-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius --}}
    <h1>Home page</h1>
    <div class="grid grid-cols-4 gap-2">
        @foreach ($this->categories() as $category)
            <a href="{{ route('category.show', $category) }}">
                <x-card round="xs" shadowless bordered>
                    {{ $category->name }}
                </x-card>
            </a>
        @endforeach
    </div>
    <div class="grid lg:grid-cols-4 grid-cols-2 gap-4 mt-4">
        @foreach ($this->products() as $product)
            <div class="h-70">
                <a href="#">
                    <x-card round="xs" shadowless borderless paddingless>
                        <div>
                            <img src="{{ $product->images[0] }}" alt="">
                        </div>
                        <div class="pt-1">
                            <h3 class="line-clamp-1 font-semibold">{{ $product->name }}</h3>
                            <p class="line-clamp-2 text-sm">{{ $product->description }}</p>
                        </div>
                    </x-card>
                </a>
            </div>
        @endforeach
    </div>
</div>
