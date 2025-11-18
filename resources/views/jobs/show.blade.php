<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">{{ $job->title }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">
        <p class="text-gray-700 mb-4">{{ $job->company }} — {{ $job->location }}</p>

        <div class="text-gray-800 mb-6">
            {{ $job->description }}
        </div>

        <div class="flex gap-4">
            <a href="{{ route('skills.test') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Take Skill Test
            </a>
            <a href="#" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Apply Now
            </a>
        </div>
    </div>
</x-app-layout>