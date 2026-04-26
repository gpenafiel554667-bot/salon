<x-app-layout>
<div class="p-6">
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold text-black">Services</h1>
        <a href="{{ route('services.create') }}" class="bg-blue-600 text-black px-4 py-2 rounded font-bold">+ Add</a>
    </div>
    <table class="w-full bg-white rounded shadow text-black">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Price</th>
                <th class="p-3 text-left">Duration</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr class="border-t">
                <td class="p-3">{{ $service->name }}</td>
                <td class="p-3">₱{{ $service->price }}</td>
                <td class="p-3">{{ $service->duration }}</td>
                <td class="p-3 flex gap-2">
                    <a href="{{ route('services.edit', $service) }}" class="bg-yellow-400 text-black px-3 py-1 rounded">Edit</a>
                    <form action="{{ route('services.destroy', $service) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="bg-red-500 text-black font-bold px-3 py-1 rounded">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>