<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class HandsetResource extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function ($handset) {
                return [
                    'id' => $handset->id,
                    'name' => $handset->name,
                    'brand' => $handset->brand,
                    'price' => $handset->price,
                    'release_date' => $handset->release_date?->format('Y-m-d'),
                    'features' => $handset->features ?? [],
                    'created_at' => $handset->created_at?->toISOString(),
                    'updated_at' => $handset->updated_at?->toISOString(),
                ];
            }),
            'pagination' => [
                'current_page' => $this->currentPage(),
                'last_page' => $this->lastPage(),
                'per_page' => $this->perPage(),
                'total' => $this->total(),
                'from' => $this->firstItem(),
                'to' => $this->lastItem(),
            ],
        ];
    }
}
