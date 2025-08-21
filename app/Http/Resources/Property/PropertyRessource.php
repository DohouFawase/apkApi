<?php

namespace App\Http\Resources\Property;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyRessource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'for_sale' => $this->for_sale,
            'for_rent' => $this->for_rent,
            'rent_periodicity' => $this->rent_periodicity,
            'status' => $this->status,
            'owner_id' => $this->owner_id,
            'full_address' => $this->full_address,
            'gps_coordinates' => $this->gps_coordinates,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // On charge conditionnellement les détails spécifiques
            'parcel_details' =>$this->parcelDetails,
            'housing_details' =>$this->housingDetails,
            
            // On charge conditionnellement les photos
            // 'photos' => PropertyPhotoResource::collection($this->whenLoaded('photos')),
        ];
    }
}
