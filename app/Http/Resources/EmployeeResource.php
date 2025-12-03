<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'employee_name' => $this->name,
            'phone'       => $this->phone,
            'department'  => $this->department,
            'join_date'   => $this->join_date,
            'status'      => $this->status,

            'email' => $this->user->email ?? null, // comes from linked User model


            // include user relationship details
            'user_id'     => $this->user_id,
            'user_name'   => $this->user?->name,  // safe null check

            // metadata
            'created_at'  => $this->created_at?->toDateString(),
            'updated_at'  => $this->updated_at?->toDateString(),
        ];
    }
}
