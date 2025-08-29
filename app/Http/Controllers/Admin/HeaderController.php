<?php

namespace App\Http\Controllers\Admin;

use App\Models\WhyUs;
use App\Models\Header;
use App\Traits\HasImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Header\HeaderRequest;

class HeaderController extends Controller
{
    use HasImage;

    public function show()
    {
        $headers = Header::first();
        
        return view("admin.pages.headers.index", compact('headers' ));
    }

    public function update(HeaderRequest $request)
    {
        $data = $request->validated();

        if (isset($data['image'])) {
            $data['image'] = $this->saveImage($data['image'], 'headers');
        }

        $about_us = Header::first();

        if ($about_us) {
            $about_us->update($data);
        } else {
            Header::create($data);
        }
        return redirect()->back()->with(__('success'), __('Header updated successfully!'));
    }
}