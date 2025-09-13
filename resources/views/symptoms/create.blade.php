@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Record New Symptom</h1>
        <p class="text-gray-600">Log your OCD symptoms to track your progress over time.</p>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('symptoms.store') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="type">
                    Symptom Type
                </label>
                <select id="type" name="type" class="w-full px-3 py-2 border rounded">
                    <option value="">Select a type...</option>
                    <option value="cleaning">Cleaning/Washing</option>
                    <option value="indecision">Indecision</option>
                    <option value="collecting">Collecting/Hoarding</option>
                    <option value="checking">Checking</option>
                    <option value="counting">Counting</option>
                    <option value="ordering">Ordering/Arranging</option>
                    <option value="rumination">Rumination</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="anxiety_level">
                    Anxiety Level (1-10)
                </label>
                <input type="number" id="anxiety_level" name="anxiety_level" min="1" max="10" 
                    class="w-full px-3 py-2 border rounded" placeholder="Rate your anxiety from 1 to 10">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="feelings">
                    Feelings
                </label>
                <textarea id="feelings" name="feelings" rows="3" 
                    class="w-full px-3 py-2 border rounded" 
                    placeholder="Describe how you're feeling..."></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="triggers">
                    Triggers (Optional)
                </label>
                <textarea id="triggers" name="triggers" rows="3" 
                    class="w-full px-3 py-2 border rounded" 
                    placeholder="What triggered these symptoms?"></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="coping_strategies">
                    Coping Strategies (Optional)
                </label>
                <textarea id="coping_strategies" name="coping_strategies" rows="3" 
                    class="w-full px-3 py-2 border rounded" 
                    placeholder="What strategies did you use to cope?"></textarea>
            </div>

            <div class="flex items-center justify-end">
                <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">
                    Record Symptom
                </button>
            </div>
        </form>
    </div>
</div>
@endsection