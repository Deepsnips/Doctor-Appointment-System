<?php
namespace App\Http\Controllers;

use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isDoctor()) {
            $todayAppointments = Appointment::where('doctor_id', $user->id)
                ->today()
                ->count();
            
            $pendingAppointments = Appointment::where('doctor_id', $user->id)
                ->pending()
                ->count();
                
            $completedToday = Appointment::where('doctor_id', $user->id)
                ->today()
                ->where('status', 'completed')
                ->count();
        } else {
            $todayAppointments = Appointment::where('patient_id', $user->id)
                ->today()
                ->count();
            
            $pendingAppointments = Appointment::where('patient_id', $user->id)
                ->pending()
                ->count();
                
            $completedToday = 0;
        }

        return view('dashboard', compact('todayAppointments', 'pendingAppointments', 'completedToday'));
    }
}