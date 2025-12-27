@extends('layouts.app')

@section('title', 'Patient Queue')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">
        <i class="fas fa-users mr-2"></i>Live Patient Queue
    </h1>

    <div class="mb-6">
        <form method="GET" action="{{ route('queue.index') }}" class="flex items-center space-x-4">
            <select name="doctor_id" id="doctorFilter" class="px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-600">
                <option value="">All Doctors</option>
                @foreach($doctors as $doctor)
                <option value="{{ $doctor->id }}" {{ $selectedDoctor == $doctor->id ? 'selected' : '' }}>
                    Dr. {{ $doctor->name }}
                </option>
                @endforeach
            </select>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </form>
    </div>

    @if($currentServing)
    <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg shadow-2xl p-8 mb-8 text-white slide-in">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm mb-2">NOW SERVING</p>
                <h2 class="text-5xl font-bold mb-2">Queue #{{ $currentServing->queue_number }}</h2>
                <p class="text-xl">{{ $currentServing->patient->name }}</p>
                <p class="text-green-100 mt-2">with Dr. {{ $currentServing->doctor->name }}</p>
            </div>
            <div class="pulse-animation">
                <i class="fas fa-procedures text-8xl opacity-50"></i>
            </div>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow-xl p-6">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-list mr-2"></i>Waiting Queue
            <span class="text-sm text-gray-500 font-normal ml-2">({{ $queue->count() }} waiting)</span>
        </h3>

        <div id="queueList" class="space-y-4">
            @forelse($queue as $appointment)
            <div class="border-l-4 border-indigo-500 bg-gray-50 p-4 rounded-r-lg hover:bg-gray-100 transition slide-in">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <div class="bg-indigo-600 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-xl">
                            {{ $appointment->queue_number }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-lg">{{ $appointment->patient->name }}</p>
                            <p class="text-sm text-gray-600">
                                <i class="fas fa-user-md mr-1"></i>Dr. {{ $appointment->doctor->name }}
                            </p>
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-clock mr-1"></i>{{ date('h:i A', strtotime($appointment->appointment_time)) }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                            {{ ucfirst($appointment->status) }}
                        </span>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-12">
                <i class="fas fa-check-circle text-6xl text-green-400 mb-4"></i>
                <p class="text-gray-600 text-lg">No patients in queue</p>
                <p class="text-gray-500 text-sm">All appointments have been served</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    // Auto-refresh queue every 10 seconds
    setInterval(function() {
        const doctorId = document.getElementById('doctorFilter').value;
        const url = new URL('{{ route("queue.live-update") }}', window.location.origin);
        if (doctorId) {
            url.searchParams.append('doctor_id', doctorId);
        }

        fetch(url)
            .then(response => response.json())
            .then(data => {
                // Update current serving
                const currentServing = data.currentServing;
                const queueList = data.queue;

                // Reload page if there are significant changes
                if (currentServing || queueList.length !== {{ $queue->count() }}) {
                    location.reload();
                }
            })
            .catch(error => console.error('Error updating queue:', error));
    }, 10000);
</script>
@endsection