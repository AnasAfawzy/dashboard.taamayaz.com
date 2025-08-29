<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HeaderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //return parent::toArray($request);
        $locale = $request->getPreferredLanguage(['en', 'ar']);

        return [
            'main_title' => $this->{'main_title_' . $locale},
            'description' => $this->{'description_' . $locale},
            'image' =>  $this->image,
        ];
    }
}