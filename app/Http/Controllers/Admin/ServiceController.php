<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use App\Traits\HasImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Service\ServiceRequest;

class ServiceController extends Controller
{
    use HasImage;

    public function __construct(public Service $model) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = $this->model->paginate();
        return view('admin.pages.services.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ServiceRequest $request)
    {
        $data = $request->validated();
        if (isset($data['image'])) {
            $data['image'] = $this->saveImage($request->file('image'), 'service');
        }
        $this->model->create($data);

        return redirect()->route('admin.services.index')->with(__('success'), __('Created service'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $service = $this->model->findOrFail($id);
        return view('admin.pages.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $service = $this->model->findOrFail($id);
        return view('admin.pages.services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ServiceRequest $request, string $id)
    {
        $data = $request->validated();
        $service = $this->model->findOrFail($id);
        if (isset($data['image'])) {
            $data['image'] = $this->saveImage($request->file('image'), 'service');
        }
        $service->update($data);

        return redirect()->route('admin.services.index')->with(__('success'), __('Updated service'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $coupon = $this->model->findOrFail($id);
        $coupon->delete();
        return redirect()->route('admin.services.index')->with(__('success'), __('Deleted service'));
    }
}
