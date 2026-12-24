<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TaskResourceLoadingTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_detail_eager_loads_relations_without_loading_nested_project_users(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create([
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);
        $task = Task::factory()->create([
            'assigned_user_id' => $user->id,
            'created_by' => $user->id,
            'updated_by' => $user->id,
            'project_id' => $project->id,
        ]);

        $userQueries = 0;
        DB::listen(function (QueryExecuted $query) use (&$userQueries) {
            if (preg_match('/\bfrom\s+[`"]?users\b/i', $query->sql)) {
                $userQueries++;
            }
        });

        $this->actingAs($user)
            ->get(route('task.show', $task))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Task/Show')
                ->where('task.project.id', $project->id)
                ->where('task.project.name', $project->name)
                ->where('task.createdBy.name', $user->name)
                ->where('task.updatedBy.name', $user->name)
                ->where('task.assignedUser.name', $user->name));

        $this->assertLessThanOrEqual(3, $userQueries);
    }

    public function test_task_index_serializes_only_the_relations_used_by_the_list(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create([
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);
        Task::factory()->create([
            'assigned_user_id' => $user->id,
            'created_by' => $user->id,
            'updated_by' => $user->id,
            'project_id' => $project->id,
        ]);

        $userQueries = 0;
        DB::listen(function (QueryExecuted $query) use (&$userQueries) {
            if (preg_match('/\bfrom\s+[`"]?users\b/i', $query->sql)) {
                $userQueries++;
            }
        });

        $this->actingAs($user)
            ->get(route('task.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Task/Index')
                ->where('tasks.data.0.project.id', $project->id)
                ->where('tasks.data.0.createdBy.name', $user->name)
                ->where('tasks.data.0.assignedUser.name', $user->name)
                ->missing('tasks.data.0.updatedBy')
                ->missing('tasks.data.0.description'));

        $this->assertLessThanOrEqual(2, $userQueries);
    }

    public function test_project_index_does_not_load_unused_project_fields_or_relations(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->create([
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        $userQueries = 0;
        DB::listen(function (QueryExecuted $query) use (&$userQueries) {
            if (preg_match('/\bfrom\s+[`"]?users\b/i', $query->sql)) {
                $userQueries++;
            }
        });

        $this->actingAs($user)
            ->get(route('project.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Project/Index')
                ->where('projects.data.0.id', $project->id)
                ->where('projects.data.0.createdBy.name', $user->name)
                ->missing('projects.data.0.updatedBy')
                ->missing('projects.data.0.description'));

        $this->assertLessThanOrEqual(1, $userQueries);
    }
}
