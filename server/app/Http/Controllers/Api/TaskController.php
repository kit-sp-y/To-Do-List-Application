<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $query = Task::where(function($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhereHas('taggedUsers', function($sq) use ($user) {
                  $sq->where('users.id', $user->id);
              });
        })->with(['category', 'taggedUsers', 'user'])->latest();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:todo,in_progress,complete',
            'deadline' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
            'tagged_user_ids' => 'array',
            'tagged_user_ids.*' => 'exists:users,id',
        ]);

        $task = $request->user()->tasks()->create($validated);

        if ($request->has('tagged_user_ids')) {
            $task->taggedUsers()->sync($request->tagged_user_ids);
        }

        return response()->json($task->load(['category', 'taggedUsers']), 201);
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:todo,in_progress,complete',
            'deadline' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
            'tagged_user_ids' => 'array',
            'tagged_user_ids.*' => 'exists:users,id',
        ]);

        $task->update($validated);

        if ($request->has('tagged_user_ids')) {
            $task->taggedUsers()->sync($request->tagged_user_ids);
        }

        return response()->json($task->load(['category', 'taggedUsers']));
    }

    public function destroy(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $task->delete();
        return response()->json(null, 204);
    }
}
