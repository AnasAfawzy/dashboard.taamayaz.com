<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AboutUsResource extends JsonResource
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
            'main_title'  => $this->{'main_title_' . $locale},
            'main_description'  => $this->{'main_description_' . $locale},
            'title_one' => $this->{'title_one_' . $locale},
            'description_one' => $this->{'description_one_' . $locale},

            'title_two' => $this->{'title_two_' . $locale},
            'description_two' => $this->{'description_two_' . $locale},

            'title_three' => $this->{'title_three_' . $locale},
            'description_three' => $this->{'description_three_' . $locale},

            'title_four' => $this->{'title_four_' . $locale},
            'description_four' => $this->{'description_four_' . $locale},

            'logo' => $this->logo,
            'image' => $this->image,





        ];
    }
}
