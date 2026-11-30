<?php

namespace App\Http\Resources;

use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Technician */
class TechnicianResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_technician' => (int) $this->id_technician,
            'name' => $this->name,
            'phone' => $this->phone,
            'status' => (int) $this->status,
            'available' => (int) $this->status === 1,
            'base_location' => new LocationResource($this->whenLoaded('baseLocation')),
        ];
    }
}
