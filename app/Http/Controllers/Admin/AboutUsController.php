<?php

namespace App\Http\Controllers\Admin;

use App\Models\AboutUs;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AboutUs\AboutUsRequest;
use App\Traits\HasImage;


class AboutUsController extends Controller
{

    use HasImage;

    public function show()
    {

        $about = AboutUs::first();
        return view("admin.pages.about_us.edit", compact("about"));
    }
    public function update(AboutUsRequest $request)
    {
        $data = $request->validated();

        if (isset($data['image'])) {
            $data['image'] = $this->saveImage($data['image'], 'about_us');
        }

        if (isset($data['logo'])) {
            $data['logo'] = $this->saveImage($data['logo'], 'about_us');
        }

        $about_us = AboutUs::first();

        if ($about_us) {
            $about_us->update($data);
        } else {
            AboutUs::create($data);
        }

        return redirect()->back()->with(__('success'), __('AboutUs updated successfully!'));
    }
}
