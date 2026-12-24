<?php

namespace App\Http\Controllers;

use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
{
    $user = Auth::id();

    $stats = Task::selectRaw("
        COUNT(CASE WHEN status = 'pending' THEN 1 END) as total_pending_tasks,
        COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as total_in_progress_tasks,
        COUNT(CASE WHEN status = 'completed' THEN 1 END) as total_completed_tasks,

        COUNT(CASE WHEN assigned_user_id = ? AND status = 'pending' THEN 1 END) as my_pending_tasks,
        COUNT(CASE WHEN assigned_user_id = ? AND status = 'in_progress' THEN 1 END) as my_in_progress_tasks,
        COUNT(CASE WHEN assigned_user_id = ? AND status = 'completed' THEN 1 END) as my_completed_tasks
    ", [$user, $user, $user])
    ->first();

    $activeTasks = DB::table('tasks as t')
        ->leftJoin('projects as p', 't.project_id', '=', 'p.id')
        ->where('t.assigned_user_id', $user)
        ->whereIn('t.status', ['pending', 'in_progress'])
        ->orderByDesc('t.created_at')
        ->limit(10)
        ->select([
            't.id',
            't.project_id',
            'p.name as project_name',
            't.name',
            't.status',
            't.priority',
            't.created_at',
            't.due_date',
        ])
        ->get();

    return Inertia('Dashboard', [
        'totalPendingTasks' => $stats->total_pending_tasks,
        'myPendingTasks' => $stats->my_pending_tasks,

        'totalInProgressTasks' => $stats->total_in_progress_tasks,
        'myInProgressTasks' => $stats->my_in_progress_tasks,

        'totalCompletedTasks' => $stats->total_completed_tasks,
        'myCompletedTasks' => $stats->my_completed_tasks,

        'activeTasks' => $activeTasks,
    ]);
}
}
