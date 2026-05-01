<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        $baseQuery = \App\Models\Task::where(function($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhereHas('taggedUsers', function($sq) use ($user) {
                  $sq->where('users.id', $user->id);
              });
        });

        $stats = [
            'total_tasks' => (clone $baseQuery)->count(),
            'completed_tasks' => (clone $baseQuery)->where('status', 'complete')->count(),
            'pending_tasks' => (clone $baseQuery)->where('status', '!=', 'complete')->count(),
            'upcoming_deadlines' => (clone $baseQuery)
                ->whereNotNull('deadline')
                ->where('status', '!=', 'complete')
                ->where('deadline', '>', now())
                ->orderBy('deadline')
                ->limit(5)
                ->get(),
            'tasks_by_category' => $user->categories()->withCount(['tasks' => function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereHas('taggedUsers', function($sq) use ($user) {
                      $sq->where('users.id', $user->id);
                  });
            }])->get(),
        ];

        return response()->json($stats);
    }
}
