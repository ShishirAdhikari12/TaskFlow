<?php

namespace App\Http\Resources;

use App\Http\Resources\Concerns\ProvidesImageUrls;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    use ProvidesImageUrls;

    public static $wrap = false;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->whenHas('description'),
            'created_at' => (new Carbon($this->created_at))->format('Y-m-d'),
            'due_date' => (new Carbon($this->due_date))->format('Y-m-d'),
            'status' => $this->status,
            'priority' => $this->priority,
            ...$this->imageUrls($this->image_path),
            'project' => $this->whenLoaded('project', fn ($project) => [
                'id' => $project->id,
                'name' => $project->name,
            ]),
            'assignedUser' => new UserResource($this->whenLoaded('assignedUser')),
            'createdBy' => new UserResource($this->whenLoaded('createdBy')),
            'updatedBy' => new UserResource($this->whenLoaded('updatedBy')),
        ];
    }
}
