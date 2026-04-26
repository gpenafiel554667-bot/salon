<x-app-layout>
<div class="p-6 max-w-xl mx-auto bg-white rounded shadow mt-6">
    <h1 class="text-2xl font-bold text-black mb-4">Add Appointment</h1>
    <form action="{{ route('appointments.store') }}" method="POST">
        @csrf
        <label class="block text-black font-semibold mb-1">Customer Name</label>
        <input name="customer_name" class="w-full border rounded px-3 py-2 mb-3 text-black" placeholder="e.g. Juan Dela Cruz">

        <label class="block text-black font-semibold mb-1">Contact</label>
        <input name="contact" class="w-full border rounded px-3 py-2 mb-3 text-black" placeholder="e.g. 09123456789">

        <label class="block text-black font-semibold mb-1">Service</label>
        <select name="service_id" class="w-full border rounded px-3 py-2 mb-3 text-black bg-white">
            <option value="" disabled selected>-- Select Service --</option>
            @foreach($services as $service)
                <option value="{{ $service->id }}">{{ $service->name }} — ₱{{ $service->price }}</option>
            @endforeach
        </select>

        <label class="block text-black font-semibold mb-1">Schedule</label>
        <input type="datetime-local" name="schedule" class="w-full border rounded px-3 py-2 mb-4 text-black">

        <div class="flex gap-2">
            <button class="bg-green-500 text-black px-5 py-2 rounded font-bold">Save</button>
            <a href="{{ route('appointments.index') }}" class="bg-gray-400 text-black px-5 py-2 rounded font-bold">Cancel</a>
        </div>
    </form>
</div>
</x-app-layout>