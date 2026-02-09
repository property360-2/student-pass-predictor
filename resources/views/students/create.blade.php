@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto">
        <div class="bg-white overflow-hidden shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Add New Student</h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500">Enter student details to predict the pass/fail outcome.</p>
            </div>
            <div class="border-t border-gray-200 px-4 py-5 sm:p-6">
                <form action="{{ route('students.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Student Name</label>
                        <div class="mt-1">
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md @error('name') border-red-500 @enderror" 
                                placeholder="e.g. John Doe" required>
                        </div>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="study_hours" class="block text-sm font-medium text-gray-700">Daily Study Hours</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input type="number" name="study_hours" id="study_hours" step="0.1" value="{{ old('study_hours') }}"
                                class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md @error('study_hours') border-red-500 @enderror" 
                                placeholder="e.g. 5.5" required>
                             <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">hrs</span>
                            </div>
                        </div>
                        @error('study_hours')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="attendance" class="block text-sm font-medium text-gray-700">Attendance Percentage</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input type="number" name="attendance" id="attendance" min="0" max="100" value="{{ old('attendance') }}"
                                class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md @error('attendance') border-red-500 @enderror" 
                                placeholder="e.g. 85" required>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">%</span>
                            </div>
                        </div>
                        @error('attendance')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('students.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mr-3">
                            Cancel
                        </a>
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Predict & Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
