<x-app-layout>
<div class="p-6 max-w-xl mx-auto bg-white rounded shadow mt-6">
    <h1 class="text-2xl font-bold text-black mb-4">Edit Appointment</h1>
    <form action="{{ route('appointments.update', $appointment) }}" method="POST">
        @csrf @method('PUT')
        <label class="block text-black font-semibold mb-1">Customer Name</label>
        <input name="customer_name" value="{{ $appointment->customer_name }}" class="w-full border rounded px-3 py-2 mb-3 text-black">

        <label class="block text-black font-semibold mb-1">Contact</label>
        <input name="contact" value="{{ $appointment->contact }}" class="w-full border rounded px-3 py-2 mb-3 text-black">

        <label class="block text-black font-semibold mb-1">Service</label>
        <select name="service_id" class="w-full border rounded px-3 py-2 mb-3 text-black bg-white">
            @foreach($services as $service)
                <option value="{{ $service->id }}" {{ $appointment->service_id == $service->id ? 'selected' : '' }}>
                    {{ $service->name }} — ₱{{ $service->price }}
                </option>
            @endforeach
        </select>

        <label class="block text-black font-semibold mb-1">Schedule</label>
        <input type="datetime-local" name="schedule" value="{{ $appointment->schedule }}" class="w-full border rounded px-3 py-2 mb-4 text-black">

        <div class="flex gap-2">
            <button class="bg-yellow-500 text-black px-5 py-2 rounded font-bold">Update</button>
            <a href="{{ route('appointments.index') }}" class="bg-gray-400 text-black px-5 py-2 rounded font-bold">Cancel</a>
    </form>
</div>
</x-app-layout>