<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StatusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id ?? $this['id'] ?? null,
            'email' => $this->email ?? $this['email'] ?? null,
            'status' => $this->status ?? $this['status'] ?? null,
            'ftd' => $this->ftd ?? $this['ftd'] ?? null,
        ];
    }
}
