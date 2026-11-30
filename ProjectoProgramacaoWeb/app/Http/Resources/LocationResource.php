<?php

namespace App\Http\Resources;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Location */
class LocationResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_location' => (int) $this->id_location,
            'name' => $this->name,
            'address' => $this->address,
            'postal_code' => $this->postal_code,
            'type' => $this->type,
            'latitude' => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
            'id_technician' => $this->id_technician !== null ? (int) $this->id_technician : null,
            'id_user' => $this->id_user !== null ? (int) $this->id_user : null,
            'technician' => new TechnicianResource($this->whenLoaded('technician')),
        ];
    }
}
