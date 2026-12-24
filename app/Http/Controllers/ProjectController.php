<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use App\Services\ImageVariantStorage;
use Illuminate\Http\UploadedFile;

// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sortField = request("sort_field", "created_at");
        $sortDirection = request("sort_direction", "desc");

        if (! \in_array($sortField, ['id', 'name', 'status', 'created_at', 'due_date'], true)) {
            $sortField = 'created_at';
        }
        if (! \in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = 'desc';
        }

        $query = Project::query()
            ->select(['id', 'name', 'status', 'due_date', 'image_path', 'created_by', 'created_at'])
            ->with('createdBy:id,name');

        if (request("name")) {
            $query->where('name', 'like', "%" . request('name') . "%");
        }
        if (request("status")) {
            $query->where('status', request('status'));
        }

        $project = $query->orderBy($sortField, $sortDirection)
            ->paginate(10)
            ->onEachSide(1);

        return inertia("Project/Index", [
            'projects' => ProjectResource::collection($project),
            'queryParams' => request()->query() ?: null,
            'success' => session('success'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Project/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request, ImageVariantStorage $imageStorage)
    {
        $data = $request->validated();
        /** @var UploadedFile|null $image */
        $image = $data['image'] ?? null;
        $crop = $data['image_crop'] ?? null;
        unset($data['image_crop']);

        $data["created_by"] = Auth::id();
        $data["updated_by"] = Auth::id();

        if ($image instanceof UploadedFile) {
            $data['image_path'] = $imageStorage->store($image, 'project', $crop);
        }
        unset($data['image']);
        Project::create($data);

        return to_route('project.index')
            ->with('success', 'Project was created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $sortField = request("sort_field", "created_at");
        $sortDirection = request("sort_direction", "desc");

        if (! \in_array($sortField, ['id', 'name', 'status', 'priority', 'created_at', 'due_date'], true)) {
            $sortField = 'created_at';
        }
        if (! \in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = 'desc';
        }

        $project->load(['createdBy:id,name', 'updatedBy:id,name']);

        $query = $project->tasks()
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

        $tasks = $query->orderBy($sortField, $sortDirection)
            ->paginate(20)
            ->onEachSide(1);

        return inertia("Project/Show", [
            'project' => new ProjectResource($project),
            'tasks' => TaskResource::collection($tasks),
            'queryParams' => request()->query() ?: null,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return inertia('Project/Edit', [
            'project' => new ProjectResource($project),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project, ImageVariantStorage $imageStorage)
    {
        $data = $request->validated();
        /** @var UploadedFile|null $image */
        $image = $data['image'] ?? null;
        $crop = $data['image_crop'] ?? null;
        unset($data['image_crop']);

        if ($image instanceof UploadedFile) {
            $oldImagePath = $project->image_path;
            $data['image_path'] = $imageStorage->store($image, 'project', $crop);
        }

        unset($data['image']);
        $data['updated_by'] = Auth::id();
        $project->update($data);
        if ($image instanceof UploadedFile) {
            $imageStorage->delete($oldImagePath);
        }

        return to_route('project.index')
            ->with('success', 'Project is Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project, ImageVariantStorage $imageStorage)
    {
        $name = $project->name;
        $imageStorage->delete($project->image_path);
        $project->delete();
        return to_route('project.index')->with('success', "Project \"$name\" is Deleted");
    }
}
