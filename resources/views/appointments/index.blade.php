<x-app-layout>
<div class="p-6">
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold text-black">Appointments</h1>
        <a href="{{ route('appointments.create') }}" class="bg-blue-600 text-black px-4 py-2 rounded font-bold">+ Add</a>
    </div>
    <table class="w-full bg-white rounded shadow text-black">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">Customer</th>
                <th class="p-3 text-left">Contact</th>
                <th class="p-3 text-left">Service</th>
                <th class="p-3 text-left">Schedule</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($appointments as $appointment)
            <tr class="border-t">
                <td class="p-3">{{ $appointment->customer_name }}</td>
                <td class="p-3">{{ $appointment->contact }}</td>
                <td class="p-3">{{ $appointment->service->name }}</td>
                <td class="p-3">{{ $appointment->schedule }}</td>
                <td class="p-3 flex gap-2">
                    <a href="{{ route('appointments.edit', $appointment) }}" class="bg-yellow-400 text-black px-3 py-1 rounded">Edit</a>
                    <form action="{{ route('appointments.destroy', $appointment) }}" method="POST">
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