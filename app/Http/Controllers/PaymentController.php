<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Appointment;

class PaymentController extends Controller
{
 public function index() {
    $payments = Payment::with('appointment')->get();
    return view('payments.index', compact('payments'));
}

public function create() {
    $appointments = Appointment::all();
    return view('payments.create', compact('appointments'));
}

public function store(Request $request) {
    Payment::create($request->all());
    return redirect()->route('payments.index');
}

public function edit(Payment $payment) {
    $appointments = Appointment::all();
    return view('payments.edit', compact('payment', 'appointments'));
}

public function update(Request $request, Payment $payment) {
    $payment->update($request->all());
    return redirect()->route('payments.index');
}

public function destroy(Payment $payment) {
    $payment->delete();
    return redirect()->route('payments.index');
}
}