<x-app-layout>
<div class="p-6 max-w-xl mx-auto bg-white rounded shadow mt-6">
    <h1 class="text-2xl font-bold text-black mb-4">Add Payment</h1>
    <form action="{{ route('payments.store') }}" method="POST">
        @csrf
        <label class="block text-black font-semibold mb-1">Appointment</label>
        <select name="appointment_id" class="w-full border rounded px-3 py-2 mb-3 text-black bg-white">
    <option value="" disabled selected>-- Select Appointment --</option>
    @foreach($appointments as $appointment)
        <option value="{{ $appointment->id }}">{{ $appointment->customer_name }} — {{ $appointment->schedule }}</option>
    @endforeach
</select>

        <label class="block text-black font-semibold mb-1">Amount</label>
        <input name="amount" type="number" class="w-full border rounded px-3 py-2 mb-3 text-black" placeholder="e.g. 500">

        <label class="block text-black font-semibold mb-1">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2 mb-4 text-black bg-white">
            <option value="Unpaid">Unpaid</option>
            <option value="Paid">Paid</option>
        </select>

        <div class="flex gap-2">
            <button class="bg-green-500 text-black px-5 py-2 rounded font-bold">Save</button>
            <a href="{{ route('payments.index') }}" class="bg-gray-400 text-black px-5 py-2 rounded font-bold">Cancel</a>
        </div>
    </form>
</div>
</x-app-layout>