<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;

class LessonController extends Controller
{
    // Get all lessons
    public function index()
    {
        $lessons = Lesson::all();

        return response()->json($lessons);
    }

    // Get a specific lesson
    public function show($id)
    {
        $lesson = Lesson::findOrFail($id);

        return response()->json($lesson);
    }

    // Create a new lesson
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $lesson = Lesson::create($validated);

        return response()->json($lesson, 201);
    }

    // Update a lesson
    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);

        $lesson->update($request->all());

        return response()->json($lesson);
    }

    // Delete a lesson
    public function destroy($id)
    {
        Lesson::destroy($id);

        return response()->json(['message' => 'Lesson deleted']);
    }
}
