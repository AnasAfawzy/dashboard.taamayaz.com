<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\CourseUser;


class CourseResource extends JsonResource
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
        'id' => $this->id,
        'name' => $this->{'name_' . $locale},
        'image' => $this->image,
        'instructors' => $this->instructors->map(function ($instructor) use ($locale) {
            return [
                'name' => $instructor->{'name_' . $locale},
                'image' => $instructor->image,
                'position' => $instructor->{'position_' . $locale}
            ];
        }),
        
            'lessons' => $this->file ? count(explode(',', $this->file)) : 0,
            'type' => $this->type,
                    'price' => ($this->price === 0 || $this->price === null) ? 'free' : $this->price,
                    'stage' => $this->stage?->{'name_' . $locale},
                    'grade' => $this->grade?->{'name_' . $locale},
                    // 'purshed'     => CourseUser::where('user_id',auth()->user()->id)->where('course_id',$this->id)->value('purshed') ?? 0,
//                     'purshed' => optional(
//     CourseUser::where('user_id', auth()->user()->id)
//               ->where('course_id', $this->id)
//               ->first()
// )->purshed ?? 0,

'purshed' => auth()->check()
    ? optional(
        CourseUser::where('user_id', auth()->id())
                  ->where('course_id', $this->id)
                  ->first()
    )->purshed ?? 0
    : 0,


                ];
            }

}
