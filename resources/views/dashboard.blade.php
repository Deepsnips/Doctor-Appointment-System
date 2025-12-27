@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">
        <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-lg p-6 slide-in hover:shadow-xl transition duration-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-calendar-day text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-600 text-sm">Today's Appointments</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $todayAppointments }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 slide-in hover:shadow-xl transition duration-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-600 text-sm">Pending</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $pendingAppointments }}</p>
                </div>
            </div>
        </div>

        @if(auth()->user()->isDoctor())
        <div class="bg-white rounded-lg shadow-lg p-6 slide-in hover:shadow-xl transition duration-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-gray-600 text-sm">Completed Today</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $completedToday }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('appointments.create') }}" class="bg-indigo-600 text-white rounded-lg shadow-lg p-8 hover:bg-indigo-700 transition duration-200 text-center slide-in">
            <i class="fas fa-plus-circle text-4xl mb-4"></i>
            <h3 class="text-xl font-bold">Book New Appointment</h3>
            <p class="text-indigo-100 mt-2">Schedule your next visit</p>
        </a>

        <a href="{{ route('queue.index') }}" class="bg-green-600 text-white rounded-lg shadow-lg p-8 hover:bg-green-700 transition duration-200 text-center slide-in">
            <i class="fas fa-users text-4xl mb-4"></i>
            <h3 class="text-xl font-bold">View Queue</h3>
            <p class="text-green-100 mt-2">Check live queue status</p>
        </a>
    </div>
</div>
@endsection