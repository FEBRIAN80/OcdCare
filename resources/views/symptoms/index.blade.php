@extends('layouts.app')
@section('title', 'Symptoms')
@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Symptom History</h1>
            <p class="text-gray-600">Track and monitor your OCD symptoms over time.</p>
        </div>
        <a href="{{ route('symptoms.create') }}" 
           class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">
            Record New Symptom
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6">
        <!-- Weekly Summary -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Weekly Summary</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-blue-50 p-4 rounded">
                    <p class="text-sm text-blue-600">Average Anxiety Level</p>
                    <p class="text-2xl font-bold">{{ number_format($weeklyAvgAnxiety ?? 0, 1) }}/10</p>
                </div>
                <div class="bg-purple-50 p-4 rounded">
                    <p class="text-sm text-purple-600">Most Common Type</p>
                    <p class="text-2xl font-bold capitalize">{{ $mostCommonType ?? 'N/A' }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded">
                    <p class="text-sm text-green-600">Total Records</p>
                    <p class="text-2xl font-bold">{{ $totalRecords ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Symptoms List -->
        <div>
            <h2 class="text-xl font-semibold mb-4">Recent Symptoms</h2>
            @if($symptoms->isEmpty())
                <p class="text-gray-500 text-center py-8">No symptoms recorded yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date/Time
                                </th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Type
                                </th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Anxiety Level
                                </th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Feelings
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($symptoms as $symptom)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $symptom->recorded_at->format('M j, Y g:i A') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 capitalize">
                                        {{ $symptom->type }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $symptom->anxiety_level }}/10
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        {{ Str::limit($symptom->feelings, 100) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $symptoms->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
