@props(['product'])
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