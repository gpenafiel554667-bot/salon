<x-app-layout>
<div class="p-6 max-w-xl mx-auto bg-white rounded shadow mt-6">
    <h1 class="text-2xl font-bold text-black mb-4">Add Service</h1>
    <form action="{{ route('services.store') }}" method="POST">
        @csrf
        <label class="block text-black font-semibold mb-1">Name</label>
        <input name="name" class="w-full border rounded px-3 py-2 mb-3 text-black" placeholder="e.g. Manicure">

        <label class="block text-black font-semibold mb-1">Price</label>
        <input name="price" type="number" class="w-full border rounded px-3 py-2 mb-3 text-black" placeholder="e.g. 250">

        <label class="block text-black font-semibold mb-1">Duration</label>
        <input name="duration" class="w-full border rounded px-3 py-2 mb-3 text-black" placeholder="e.g. 30 mins">

        <label class="block text-black font-semibold mb-1">Description</label>
        <textarea name="description" class="w-full border rounded px-3 py-2 mb-4 text-black" placeholder="Short description..."></textarea>

        <div class="flex gap-2">
            <button class="bg-green-500 text-black px-5 py-2 rounded font-bold">Save</button>
            <a href="{{ route('services.index') }}" class="bg-gray-400 text-black px-5 py-2 rounded font-bold">Cancel</a>
        </div>
    </form>
</div>
</x-app-layout>