@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-200 flex items-center justify-center">
    <div class="w-full max-w-3xl bg-white rounded-2xl shadow-xl p-8">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-6 text-center">
            🚀 AI Content Generator
        </h1>

        <form method="POST" action="{{ route('ai.generate') }}" class="space-y-6">
            @csrf
            <div>
                <label for="prompt" class="block text-sm font-medium text-gray-700 mb-2">
                    Enter your prompt
                </label>
                <textarea 
                    name="prompt" 
                    id="prompt" 
                    rows="5" 
                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-gray-800 p-4 resize-none"
                    placeholder="Write something creative...">{{ old('prompt') }}</textarea>
            </div>

            <div class="flex justify-center">
                <button type="submit" 
                        class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white text-lg font-semibold rounded-xl shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                    ✨ Generate with AI
                </button>
            </div>
        </form>

        @if(isset($response))
            <div class="mt-8 p-6 bg-gradient-to-r from-indigo-50 to-blue-50 border-l-4 border-indigo-500 rounded-lg shadow-inner">
                <h2 class="text-xl font-bold text-indigo-700 mb-3">AI Response:</h2>
                <p class="text-gray-800 leading-relaxed">{{ $response }}</p>
            </div>
        @endif
    </div>
</div>
@endsection