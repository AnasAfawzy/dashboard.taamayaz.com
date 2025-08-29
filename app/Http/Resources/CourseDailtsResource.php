<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\CourseUser;


class CourseDailtsResource extends JsonResource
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
            'id'          => $this->id,
            'name'        => $this->{'name_' . $locale},
            'description' => $this->{'description_' . $locale},

            'image'       => $this->image,

            'instructors' => $this->instructors->map(function ($instructor) use ($locale) {
                return [
                    'name'  => $instructor->{'name_' . $locale},
                    'image' => $instructor->image,
                ];
            }),
            'type'        => $this->type,
            'lessons'     => $this->file ? count(explode(',', $this->file)) : 0,
            'price'       => ($this->price === 0 || $this->price === null) ? 'free' : $this->price,
            'stage'       => $this->stage?->{'name_' . $locale},
            'grade'       => $this->grade?->{'name_' . $locale},
            'link_zoom'   => $this->link_zoom,
            'file'        => $this->file,
            // 'video'       => $this->video,
            'video' => collect(json_decode($this->video, true))
    ->filter()
    ->map(function ($url) {
        return ['src' => $url];
    })
    ->values(),

            // 'purshed'     => CourseUser::where('user_id',auth()->user()->id)->where('course_id',$this->id)->value('purshed') ?? 0,
//             'purshed' => optional(
//     CourseUser::where('user_id', auth()->user()->id)
//               ->where('course_id', $this->id)
//               ->first()
// )->purshed ?? 0,

'purshed' => auth()->check() ? optional(
    CourseUser::where('user_id', auth()->user()->id)
              ->where('course_id', $this->id)
              ->first()
)->purshed ?? 0 : 0,


        ];
    }
}
