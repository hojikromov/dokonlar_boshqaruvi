<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TovarResource extends JsonResource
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
            'name' => $this->name,
            'kategoriya' => $this->kategoriya->name,
            'taminotchi' => $this->taminotchi->name,
            'sotib olish narxi' => $this->buy_price,
            'sotish narxi' => $this->sell_price,
        ];   
    }       
}    
