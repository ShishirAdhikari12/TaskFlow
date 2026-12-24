<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $today = now()->startOfDay();
        $nextWeek = $today->copy()->addDays(7);

        $stats = Task::query()
            ->where('assigned_user_id', $userId)
            ->selectRaw("
                COUNT(*) as total_tasks,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_tasks,
                COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as in_progress_tasks,
                COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_tasks,
                COUNT(CASE WHEN status IN ('pending', 'in_progress') AND due_date < ? THEN 1 END) as overdue_tasks,
                COUNT(CASE WHEN status IN ('pending', 'in_progress') AND due_date >= ? AND due_date < ? THEN 1 END) as due_soon_tasks
            ", [
                $today->toDateTimeString(),
                $today->toDateTimeString(),
                $nextWeek->toDateTimeString(),
            ])
            ->first();

        $activeTasks = DB::table('tasks as t')
            ->leftJoin('projects as p', 't.project_id', '=', 'p.id')
            ->where('t.assigned_user_id', $userId)
            ->whereIn('t.status', ['pending', 'in_progress'])
            ->orderByRaw('CASE WHEN t.due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('t.due_date')
            ->orderByDesc('t.created_at')
            ->limit(6)
            ->select([
                't.id',
                't.project_id',
                'p.name as project_name',
                't.name',
                't.status',
                't.priority',
                't.due_date',
            ])
            ->get()
            ->map(function ($task) use ($today) {
                $dueDate = $task->due_date ? Carbon::parse($task->due_date) : null;
                $task->due_date = $dueDate?->toDateString();
                $task->is_overdue = $dueDate?->lt($today) ?? false;

                return $task;
            });

        return Inertia('Dashboard', [
            'totalTasks' => (int) $stats->total_tasks,
            'pendingTasks' => (int) $stats->pending_tasks,
            'inProgressTasks' => (int) $stats->in_progress_tasks,
            'completedTasks' => (int) $stats->completed_tasks,
            'overdueTasks' => (int) $stats->overdue_tasks,
            'dueSoonTasks' => (int) $stats->due_soon_tasks,
            'activeTasks' => $activeTasks,
        ]);
    }
}
