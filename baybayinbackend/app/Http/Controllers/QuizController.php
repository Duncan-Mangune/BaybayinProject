<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuizController extends Controller
{
    // Get quiz for a lesson
    public function getQuiz($id)
    {
        $quizzes = [
            1 => [
                ['question' => 'What is Baybayin?', 'choices' => ['Alphabet', 'Number system', 'Dance', 'Language'], 'answer' => 'Alphabet'],
                ['question' => 'Baybayin originated in?', 'choices' => ['Japan', 'Philippines', 'China', 'India'], 'answer' => 'Philippines'],
            ],
            2 => [
                ['question' => 'Which symbol represents "A"?', 'choices' => ['ᜀ', 'ᜁ', 'ᜂ', 'ᜃ'], 'answer' => 'ᜀ'],
            ],
        ];

        return response()->json($quizzes[$id] ?? []);
    }

    // Submit quiz answers
    public function submitQuiz(Request $request, $id)
    {
        $answers = $request->input('answers'); // expects array of answers
        $score = 0;

        $quizzes = [
            1 => [
                ['answer' => 'Alphabet'],
                ['answer' => 'Philippines'],
            ],
            2 => [
                ['answer' => 'ᜀ'],
            ],
        ];

        if (!isset($quizzes[$id])) {
            return response()->json(['message' => 'Quiz not found'], 404);
        }

        foreach ($quizzes[$id] as $index => $quiz) {
            if (isset($answers[$index]) && $answers[$index] == $quiz['answer']) {
                $score++;
            }
        }

        return response()->json([
            'score' => $score,
            'total' => count($quizzes[$id])
        ]);
    }
}
