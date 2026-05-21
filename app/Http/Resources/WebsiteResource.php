<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WebsiteResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'  => $this->id,
            'url' => $this->url,
        ];
    }
}
