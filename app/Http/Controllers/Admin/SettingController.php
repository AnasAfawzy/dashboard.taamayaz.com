<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use App\Traits\HasImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Setting\SettingRequest;

class SettingController extends Controller
{
    use HasImage;
    public function show()
    {

        $setting = Setting::first();
        return view("admin.pages.setting.edit", compact("setting"));
    }
    public function update(SettingRequest $request)
    {
        $data = $request->validated();

        if (isset($data['image_courses'])) {
            $data['image_courses'] = $this->saveImage($data['image_courses'], 'settings');
        }
        if (isset($data['image_instructors'])) {
            $data['image_instructors'] = $this->saveImage($data['image_instructors'], 'settings');
        }
        if (isset($data['image_about_us'])) {
            $data['image_about_us'] = $this->saveImage($data['image_about_us'], 'settings');
        }

        $PrivacyPolicy = Setting::first();

        if ($PrivacyPolicy) {
            $PrivacyPolicy->update($data);
        } else {
            Setting::create($data);
        }

        return redirect()->back()->with(__('success'), __('Setting updated successfully!'));
    }
}
