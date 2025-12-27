@extends('layouts.app')

@section('title', 'My Appointments')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-calendar-check mr-2"></i>My Appointments
        </h1>
        @if(auth()->user()->isPatient())
        <a href="{{ route('appointments.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition duration-200">
            <i class="fas fa-plus mr-2"></i>Book New
        </a>
        @endif
    </div>

    <div class="grid gap-6">
        @forelse($appointments as $appointment)
        <div class="bg-white rounded-lg shadow-lg p-6 slide-in hover:shadow-xl transition duration-200">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <div class="flex items-center mb-4">
                        <span class="text-2xl font-bold text-indigo-600 mr-4">#{{ $appointment->queue_number }}</span>
                        @if($appointment->status == 'pending')
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">Pending</span>
                        @elseif($appointment->status == 'confirmed')
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">Confirmed</span>
                        @elseif($appointment->status == 'in_progress')
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium pulse-animation">In Progress</span>
                        @elseif($appointment->status == 'completed')
                        <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">Completed</span>
                        @else
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">Cancelled</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if(auth()->user()->isDoctor())
                        <div>
                            <p class="text-sm text-gray-600">Patient</p>
                            <p class="font-semibold text-gray-800"><i class="fas fa-user mr-2"></i>{{ $appointment->patient->name }}</p>
                            <p class="text-sm text-gray-600">{{ $appointment->patient->phone }}</p>
                        </div>
                        @else
                        <div>
                            <p class="text-sm text-gray-600">Doctor</p>
                            <p class="font-semibold text-gray-800"><i class="fas fa-user-md mr-2"></i>Dr. {{ $appointment->doctor->name }}</p>
                        </div>
                        @endif

                        <div>
                            <p class="text-sm text-gray-600">Date & Time</p>
                            <p class="font-semibold text-gray-800">
                                <i class="fas fa-calendar mr-2"></i>{{ $appointment->appointment_date->format('M d, Y') }}
                            </p>
                            <p class="text-sm text-gray-600">
                                <i class="fas fa-clock mr-2"></i>{{ date('h:i A', strtotime($appointment->appointment_time)) }}
                            </p>
                        </div>
                    </div>

                    @if($appointment->symptoms)
                    <div class="mt-4">
                        <p class="text-sm text-gray-600">Symptoms</p>
                        <p class="text-gray-800">{{ $appointment->symptoms }}</p>
                    </div>
                    @endif
                </div>

                @if(auth()->user()->isDoctor() && in_array($appointment->status, ['confirmed', 'pending', 'in_progress']))
                <div class="ml-4 flex flex-col space-y-2">
                    @if($appointment->status != 'in_progress')
                    <form method="POST" action="{{ route('appointments.update-status', $appointment) }}">
                        @csrf
                        <input type="hidden" name="status" value="in_progress">
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition text-sm">
                            <i class="fas fa-play mr-1"></i>Start
                        </button>
                    </form>
                    @endif

                    @if($appointment->status == 'in_progress')
                    <form method="POST" action="{{ route('appointments.update-status', $appointment) }}">
                        @csrf
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                            <i class="fas fa-check mr-1"></i>Complete
                        </button>
                    </form>
                    @endif

                    <form method="POST" action="{{ route('appointments.update-status', $appointment) }}">
                        @csrf
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition text-sm">
                            <i class="fas fa-times mr-1"></i>Cancel
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-lg p-12 text-center">
            <i class="fas fa-calendar-times text-6xl text-gray-400 mb-4"></i>
            <p class="text-gray-600 text-lg">No appointments found</p>
            @if(auth()->user()->isPatient())
            <a href="{{ route('appointments.create') }}" class="inline-block mt-4 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                Book Your First Appointment
            </a>
            @endif
        </div>
        @endforelse
    </div>
</div>
@endsection