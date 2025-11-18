<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Skill Test</h2>
    </x-slot>

    <form method="POST" action="{{ route('skills.test.submit') }}" class="space-y-6">
        @csrf

        @foreach ($questions as $question)
            <div class="p-4 bg-white rounded shadow">
                <p class="font-semibold">{{ $loop->iteration }}. {{ $question->text }}</p>

                @foreach ($question->answers as $answer)
                    <label class="block mt-2">
                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" required>
                        {{ $answer->text }}
                    </label>
                @endforeach
            </div>
        @endforeach

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Submit Test
        </button>
    </form>
</x-app-layout>