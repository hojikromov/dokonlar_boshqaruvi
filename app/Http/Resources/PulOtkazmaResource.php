<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PulOtkazmaResource extends JsonResource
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
            'type' => $this->type,
            'from filial or Main' => optional($this->filial)->name,
            'taminotchi' => optional($this->taminotchi)->name,
            'amount' => $this->amount,          
            'description' => $this->description,
        ];
    }
}
