<x-layouts::app>
    <h1 class="">Categories List</h1>
    <div class=" grid grid-cols-3 gap-4">
        @foreach ($categories as $category)
        <div class="w-90 h-50 bg-[#d8a37b] relative">
            <h1>{{ $category->name }}</h1>
            <div class="absolute bottom-4 right-4">
                <a href="{{ route('category.show', $category) }}" class="px-4 py-2 bg-[#34454c] text-white rounded-lg">See Products</a>
            </div>
        </div>
        @endforeach
    </div>
</x-layouts::app>
