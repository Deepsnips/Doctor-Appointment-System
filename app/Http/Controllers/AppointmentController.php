<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isDoctor()) {
            $appointments = Appointment::where('doctor_id', $user->id)
                ->with('patient')
                ->orderBy('appointment_date', 'desc')
                ->orderBy('queue_number')
                ->get();
        } else {
            $appointments = Appointment::where('patient_id', $user->id)
                ->with('doctor')
                ->orderBy('appointment_date', 'desc')
                ->get();
        }

        return view('appointments.index', compact('appointments'));
    }

    public function create()
    {
        $doctors = User::where('role', 'doctor')->get();
        return view('appointments.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'symptoms' => 'nullable|string',
        ]);

        $queueNumber = Appointment::where('doctor_id', $request->doctor_id)
            ->whereDate('appointment_date', $request->appointment_date)
            ->max('queue_number') + 1;

        Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'symptoms' => $request->symptoms,
            'status' => 'confirmed',
            'queue_number' => $queueNumber,
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment booked successfully! Your queue number is ' . $queueNumber);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled',
        ]);

        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Appointment status updated successfully!');
    }
}