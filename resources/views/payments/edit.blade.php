<x-app-layout>
<div class="p-6 max-w-xl mx-auto bg-white rounded shadow mt-6">
    <h1 class="text-2xl font-bold text-black mb-4">Edit Payment</h1>
    <form action="{{ route('payments.update', $payment) }}" method="POST">
        @csrf @method('PUT')
        <label class="block text-black font-semibold mb-1">Appointment</label>
        <select name="appointment_id" class="w-full border rounded px-3 py-2 mb-3 text-black bg-white">
            @foreach($appointments as $appointment)
                <option value="{{ $appointment->id }}" {{ $payment->appointment_id == $appointment->id ? 'selected' : '' }}>
                    {{ $appointment->customer_name }} — {{ $appointment->schedule }}
                </option>
            @endforeach
        </select>

        <label class="block text-black font-semibold mb-1">Amount</label>
        <input name="amount" type="number" value="{{ $payment->amount }}" class="w-full border rounded px-3 py-2 mb-3 text-black">

        <label class="block text-black font-semibold mb-1">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2 mb-4 text-black bg-white">
            <option value="Unpaid" {{ $payment->status == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
            <option value="Paid" {{ $payment->status == 'Paid' ? 'selected' : '' }}>Paid</option>
        </select>

        <div class="flex gap-2">
            <button class="bg-yellow-500 text-black px-5 py-2 rounded font-bold">Update</button>
            <a href="{{ route('payments.index') }}" class="bg-gray-400 text-black px-5 py-2 rounded font-bold">Cancel</a>
        </div>
    </form>
</div>
</x-app-layout>