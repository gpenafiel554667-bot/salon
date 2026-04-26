<x-app-layout>
<div class="p-6">
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold text-black">Payments</h1>
        <a href="{{ route('payments.create') }}" class="bg-blue-600 text-black px-4 py-2 rounded font-bold">+ Add</a>
    </div>
    <table class="w-full bg-white rounded shadow text-black">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">Customer</th>
                <th class="p-3 text-left">Amount</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
            <tr class="border-t">
                <td class="p-3">{{ $payment->appointment->customer_name }}</td>
                <td class="p-3">₱{{ $payment->amount }}</td>
                <td class="p-3">
                    <span class="{{ $payment->status == 'Paid' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} px-2 py-1 rounded text-sm font-semibold">
                        {{ $payment->status }}
                    </span>
                </td>
                <td class="p-3 flex gap-2">
                    <a href="{{ route('payments.edit', $payment) }}" class="bg-yellow-400 text-black px-3 py-1 rounded">Edit</a>
                    <form action="{{ route('payments.destroy', $payment) }}" method="POST">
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