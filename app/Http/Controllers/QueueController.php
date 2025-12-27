<?php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index(Request $request)
    {
        $doctors = User::where('role', 'doctor')->get();
        $selectedDoctor = $request->doctor_id;

        $query = Appointment::today()
            ->pending()
            ->with(['patient', 'doctor'])
            ->orderBy('queue_number');

        if ($selectedDoctor) {
            $query->where('doctor_id', $selectedDoctor);
        }

        $queue = $query->get();
        
        $currentServing = Appointment::today()
            ->where('status', 'in_progress')
            ->when($selectedDoctor, fn($q) => $q->where('doctor_id', $selectedDoctor))
            ->first();

        return view('queue.index', compact('queue', 'doctors', 'selectedDoctor', 'currentServing'));
    }

    public function liveUpdate(Request $request)
    {
        $doctorId = $request->doctor_id;

        $currentServing = Appointment::today()
            ->where('status', 'in_progress')
            ->when($doctorId, fn($q) => $q->where('doctor_id', $doctorId))
            ->with(['patient', 'doctor'])
            ->first();

        $queue = Appointment::today()
            ->pending()
            ->when($doctorId, fn($q) => $q->where('doctor_id', $doctorId))
            ->with(['patient', 'doctor'])
            ->orderBy('queue_number')
            ->get();

        return response()->json([
            'currentServing' => $currentServing,
            'queue' => $queue,
        ]);
    }
}