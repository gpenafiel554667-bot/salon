<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;  // ← MISSING THIS!
use App\Models\Appointment;
use App\Models\Service;

class AppointmentController extends Controller  // ← MISSING class wrapper!
{
    public function index() {
        $appointments = Appointment::with('service')->get();
        return view('appointments.index', compact('appointments'));
    }

    public function create() {
        $services = Service::all();
        return view('appointments.create', compact('services'));
    }

    public function store(Request $request) {
        Appointment::create($request->all());
        return redirect()->route('appointments.index');
    }

    public function edit(Appointment $appointment) {
        $services = Service::all();
        return view('appointments.edit', compact('appointment', 'services'));
    }

    public function update(Request $request, Appointment $appointment) {
        $appointment->update($request->all());
        return redirect()->route('appointments.index');
    }

    public function destroy(Appointment $appointment) {
        $appointment->delete();
        return redirect()->route('appointments.index');
    }
}