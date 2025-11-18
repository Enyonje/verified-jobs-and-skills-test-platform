<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Answer;
use App\Models\TestResult;

class TestController extends Controller
{
    // Show the skill test form
    public function show()
    {
        // Fetch 5 random questions with their answers
        $questions = Question::with('answers')->inRandomOrder()->take(5)->get();

        return view('skills.test', compact('questions'));
    }

    public function results()
{
    $results = \App\Models\TestResult::latest()->get();
    return view('skills.results', compact('results'));
}

    // Handle test submission and calculate score
   public function submit(Request $request)
{
    $submittedAnswers = $request->input('answers', []);
    $questions = Question::with('answers')->whereIn('id', array_keys($submittedAnswers))->get();

    $score = 0;

    foreach ($questions as $question) {
        foreach ($question->answers as $answer) {
            $answer->selected = ($submittedAnswers[$question->id] == $answer->id);
            if ($answer->is_correct && $answer->selected) {
                $score++;
            }
        }
    }

    // Save result to database
    TestResult::create([
        'user_id' => auth()->id(), // null if guest
        'score' => $score,
        'total' => count($submittedAnswers),
    ]);

    return view('skills.result', [
        'score' => $score,
        'total' => count($submittedAnswers),
        'questions' => $questions,
    ]);
}
}