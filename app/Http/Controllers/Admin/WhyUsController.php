<?php

namespace App\Http\Controllers\Admin;

use App\Models\WhyUs;
use App\Traits\HasImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WhyUs\WhyUsRequest;

class WhyUsController extends Controller
{
    use HasImage;

    public function show()
    {
        $why_us = WhyUs::first();
        return view("admin.pages.why_us.index", compact('why_us'));
    }

    public function update(WhyUsRequest $request)
    {
        $data = $request->validated();

        if (isset($data['image'])) {
            $data['image'] = $this->saveImage($data['image'], 'why_us');
        }
        $why_us = WhyUs::first();

        if ($why_us) {
            $why_us->update($data);
        } else {
            WhyUs::create($data);
        }
        return redirect()->back()->with(__('success'), __('Why Us updated successfully!'));
    }
}
