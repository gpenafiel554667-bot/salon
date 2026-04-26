<x-app-layout>
<div class="p-6 max-w-xl mx-auto bg-white rounded shadow mt-6">
    <h1 class="text-2xl font-bold text-black mb-4">Edit Service</h1>
    <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf @method('PUT')
        <label class="block text-black font-semibold mb-1">Name</label>
        <input name="name" value="{{ $service->name }}" class="w-full border rounded px-3 py-2 mb-3 text-black">

        <label class="block text-black font-semibold mb-1">Price</label>
        <input name="price" value="{{ $service->price }}" type="number" class="w-full border rounded px-3 py-2 mb-3 text-black">

        <label class="block text-black font-semibold mb-1">Duration</label>
        <input name="duration" value="{{ $service->duration }}" class="w-full border rounded px-3 py-2 mb-3 text-black">

        <label class="block text-black font-semibold mb-1">Description</label>
        <textarea name="description" class="w-full border rounded px-3 py-2 mb-4 text-black">{{ $service->description }}</textarea>

        <div class="flex gap-2">
            <button class="bg-yellow-500 text-black px-5 py-2 rounded font-bold">Update</button>
            <a href="{{ route('services.index') }}" class="bg-gray-400 text-black px-5 py-2 rounded font-bold">Cancel</a>
        </div>
    </form>
</div>
</x-app-layout>