<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Test Results</h2>
    </x-slot>

    <div class="p-6 bg-white rounded shadow space-y-6">
        <p class="text-lg">You scored <strong>{{ $score }}</strong> out of {{ $total }}.</p>

        @foreach ($questions as $question)
            <div class="p-4 bg-gray-50 rounded border">
                <p class="font-semibold">{{ $loop->iteration }}. {{ $question->text }}</p>

                @foreach ($question->answers as $answer)
                    <div class="mt-2 px-3 py-1 rounded
                        @if ($answer->is_correct)
                            bg-green-100 text-green-800
                        @elseif ($answer->selected)
                            bg-red-100 text-red-800
                        @else
                            bg-white
                        @endif
                    ">
                        {{ $answer->text }}
                        @if ($answer->is_correct)
                            <span class="ml-2 text-sm font-semibold">(Correct)</span>
                        @elseif ($answer->selected)
                            <span class="ml-2 text-sm font-semibold">(Your Answer)</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach

        <div class="mt-6">
            <a href="{{ route('skills.test') }}" class="text-blue-600 hover:underline mr-4">Retake Test</a>
            <a href="{{ route('jobs.index') }}" class="text-green-600 hover:underline">Browse Jobs</a>
        </div>
    </div>
</x-app-layout>