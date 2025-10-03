<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SotibOlishResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [  
            'id' => $this->id,
            'taminotchi' => $this->taminotchi->name,
            'tovar' => $this->product->name,
            'quantity' => $this->quantity,
            'unit price' => $this->unit_price,
            'total amount' => $this->total_amount,
        ];  
    }
}
