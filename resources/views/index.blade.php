<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Welcome to Verified Jobs</h2>
    </x-slot>

    <div class="mt-8 px-4">
        <h3 class="text-xl font-semibold mb-4">Featured Jobs</h3>

        @forelse ($featuredJobs as $job)
            <div class="mb-4 p-4 border rounded shadow-sm">
                <h4 class="text-lg font-bold">{{ $job->title }}</h4>
                <p class="text-gray-600">{{ $job->company }} — {{ $job->location }}</p>
                <a href="#" class="text-blue-600 hover:underline">View Details</a>
            </div>
        @empty
            <p class="text-gray-500">No jobs available at the moment.</p>
        @endforelse

      <a href="{{ route('jobs.show', $job) }}" class="text-xl font-semibold text-blue-600 hover:underline">
    {{ $job->title }}
</a>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <h1 class="text-2xl font-bold mb-4">Find Verified Jobs Fast</h1>
                <p class="text-gray-700 mb-6">Explore curated job listings and take skill tests to launch your career.</p>

                <div class="flex gap-4">
                    @auth
                        <a href="{{ route('jobs.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Browse Jobs</a>
                    @else
                        <a href="{{ route('login') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Log In</a>
                        <a href="{{ route('register') }}" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>