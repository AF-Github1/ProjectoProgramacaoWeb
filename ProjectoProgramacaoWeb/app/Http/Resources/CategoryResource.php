<?php

namespace App\Http\Resources;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Category */
class CategoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_category' => (int) $this->id_category,
            'name' => $this->name,
            'description' => $this->description,
            'equipment_count' => $this->whenCounted('equipment'),
        ];
    }
}
