<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Http\Resources\TaskResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use App\Services\ImageVariantStorage;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sortField = request("sort_field", "created_at");
        $sortDirection = request("sort_direction", "desc");

        if (! \in_array($sortField, ['id', 'name', 'status', 'priority', 'created_at', 'due_date'], true)) {
            $sortField = 'created_at';
        }
        if (! \in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = 'desc';
        }

        $query = Task::query()
            ->select([
                'id',
                'name',
                'image_path',
                'status',
                'priority',
                'created_at',
                'due_date',
                'created_by',
                'assigned_user_id',
                'project_id',
            ])
            ->with([
                'createdBy:id,name',
                'assignedUser:id,name',
                'project:id,name',
            ]);

        if (request("name")) {
            $query->where('name', 'like', "%" . request('name') . "%");
        }
        if (request("status")) {
            $query->where('status', request('status'));
        }
        if (request("priority")) {
            $query->where('priority', request('priority'));
        }

        $task = $query->orderBy($sortField, $sortDirection)
            ->paginate(20)
            ->onEachSide(1);

        return inertia("Task/Index", [
            'tasks' => TaskResource::collection($task),
            'queryParams' => request()->query() ?: null,
            'success' => session('success'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = DB::table('users')
            ->select('users.id', 'users.name')
            ->get();
        $projects = DB::table('projects as p')
            ->select('p.id', 'p.name')
            ->orderBy('created_at', 'desc')
            ->get();

        return inertia('Task/Create', [
            'users' => $users,
            'projects' => $projects,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request, ImageVariantStorage $imageStorage)
    {
        $data = $request->validated();
        /** @var UploadedFile|null $image */
        $image = $data['image'] ?? null;
        $crop = $data['image_crop'] ?? null;
        unset($data['image_crop']);

        $data["created_by"] = Auth::id();
        $data["updated_by"] = Auth::id();

        if ($image instanceof UploadedFile) {
            $data['image_path'] = $imageStorage->store($image, 'task', $crop);
        }
        unset($data['image']);
        Task::create($data);

        return to_route('task.index')
            ->with('success', 'Task was created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $task->load([
            'createdBy:id,name',
            'updatedBy:id,name',
            'assignedUser:id,name',
            'project:id,name',
        ]);

        return inertia("Task/Show", [
            'task' => new TaskResource($task),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $task->load([
            'assignedUser:id,name',
            'project:id,name',
        ]);

        $users = DB::table('users')
            ->select('users.id', 'users.name')
            ->get();

        $projects = DB::table('projects as p')
            ->select('p.id', 'p.name')
            ->orderBy('created_at', 'desc')
            ->get();

        return inertia('Task/Edit', [
            'users' => $users,
            'projects' => $projects,
            'task' => new TaskResource($task),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task, ImageVariantStorage $imageStorage)
    {
        $data = $request->validated();
        /** @var UploadedFile|null $image */
        $image = $data['image'] ?? null;
        $crop = $data['image_crop'] ?? null;
        unset($data['image_crop']);

        if ($image instanceof UploadedFile) {
            $oldImagePath = $task->image_path;
            $data['image_path'] = $imageStorage->store($image, 'task', $crop);
        }

        unset($data['image']);
        $data['updated_by'] = Auth::id();
        $task->update($data);
        if ($image instanceof UploadedFile) {
            $imageStorage->delete($oldImagePath);
        }

        return to_route('task.index')
            ->with('success', 'Task is Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task, ImageVariantStorage $imageStorage)
    {
        $name = $task->name;
        $imageStorage->delete($task->image_path);
        $task->delete();
        return to_route('task.index')->with('success', "Task \"$name\" is Deleted");
    }

    public function myTasks()
    {
        $sortField = request("sort_field", "created_at");
        $sortDirection = request("sort_direction", "desc");

        if (! \in_array($sortField, ['id', 'name', 'status', 'priority', 'created_at', 'due_date'], true)) {
            $sortField = 'created_at';
        }
        if (! \in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = 'desc';
        }

        $user = Auth::id();

        $query = Task::query()
            ->where('assigned_user_id', $user)
            ->select([
                'id',
                'name',
                'image_path',
                'status',
                'priority',
                'created_at',
                'due_date',
                'created_by',
                'assigned_user_id',
                'project_id',
            ])
            ->with([
                'createdBy:id,name',
                'assignedUser:id,name',
                'project:id,name',
            ]);

        if (request("name")) {
            $query->where('name', 'like', "%" . request('name') . "%");
        }
        if (request("status")) {
            $query->where('status', request('status'));
        }
        if (request("priority")) {
            $query->where('priority', request('priority'));
        }

        $task = $query->orderBy($sortField, $sortDirection)
            ->paginate(20)
            ->onEachSide(1);

        return inertia("Task/Index", [
            'tasks' => TaskResource::collection($task),
            'queryParams' => request()->query() ?: null,
            'success' => session('success'),
        ]);
    }
}
