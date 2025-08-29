<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->getPreferredLanguage(['en', 'ar']);

        return [
            'description' => $this->{'description_' . $locale},
            'twitter' =>  $this->twitter,
            'facebook' => $this->facebook,
            'youtube' => $this->youtube,
            'tiktok' => $this->tiktok,
            'instagram' => $this->instagram,
            'telegram' => $this->telegram,
            'whatsapp' => $this->whatsapp,
            'snapchat' => $this->snapchat,
            'image_courses' => $this->image_courses,
            'image_instructors' => $this->image_instructors,
            'image_about_us' => $this->image_about_us,

        ];
    }
}
