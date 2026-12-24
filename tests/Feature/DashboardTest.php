<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_counts_only_assigned_tasks_and_shows_deadline_context(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $project = Project::factory()->create([
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);
        $taskDefaults = [
            'created_by' => $user->id,
            'updated_by' => $user->id,
            'assigned_user_id' => $user->id,
            'project_id' => $project->id,
        ];

        $overdueTask = Task::factory()->create($taskDefaults + [
            'name' => 'Past due task',
            'status' => 'pending',
            'due_date' => now()->subDay(),
        ]);
        Task::factory()->create($taskDefaults + [
            'name' => 'Upcoming task',
            'status' => 'pending',
            'due_date' => now()->addDays(2),
        ]);
        Task::factory()->create($taskDefaults + [
            'name' => 'Unscheduled task',
            'status' => 'in_progress',
            'due_date' => null,
        ]);
        Task::factory()->create($taskDefaults + [
            'name' => 'Finished task',
            'status' => 'completed',
            'due_date' => now()->subDay(),
        ]);
        Task::factory()->create([
            ...$taskDefaults,
            'assigned_user_id' => $otherUser->id,
            'status' => 'pending',
            'due_date' => now()->subDay(),
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('totalTasks', 4)
                ->where('pendingTasks', 2)
                ->where('inProgressTasks', 1)
                ->where('completedTasks', 1)
                ->where('overdueTasks', 1)
                ->where('dueSoonTasks', 1)
                ->has('activeTasks', 3)
                ->where('activeTasks.0.id', $overdueTask->id)
                ->where('activeTasks.0.is_overdue', true)
                ->where('activeTasks.2.due_date', null)
                ->where('activeTasks.2.is_overdue', false));
    }
}
