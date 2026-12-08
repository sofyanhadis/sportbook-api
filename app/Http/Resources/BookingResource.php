<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_name' => $this->customer_name,
            'customer_phone' => $this->customer_phone,
            'booking_date' => $this->booking_date,
            'start_time' => $this->start_time,
            'duration_hours' => $this->duration_hours,
            'total_price' => $this->total_price,
            'status' => $this->status,
            'court' => new CourtResource($this->whenLoaded('court')),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}