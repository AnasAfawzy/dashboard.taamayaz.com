<?php

namespace App\Http\Controllers\Admin;

use App\Models\Company;
use App\Traits\HasImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Company\CompanyRequest;

class CompanyController extends Controller
{
    use HasImage;

    public function __construct(public Company $model) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = $this->model->paginate();
        return view('admin.pages.companies.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyRequest $request)
    {
        $data = $request->validated();
        if ($data['image']) {
            $data['image'] = $this->saveImage($request->file('image'), 'company');
        }
        $this->model->create($data);

        return redirect()->route('admin.companies.index')->with(__('success'), __('Created company'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $company = $this->model->findOrFail($id);
        return view('admin.pages.companies.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $company = $this->model->findOrFail($id);
        return view('admin.pages.companies.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompanyRequest $request, string $id)
    {
        $data = $request->validated();
        $company = $this->model->findOrFail($id);
        if (isset($data['image'])) {
            $data['image'] = $this->saveImage($request->file('image'), 'company');
        }
        $company->update($data);

        return redirect()->route('admin.companies.index')->with('success', 'Updated company');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $coupon = $this->model->findOrFail($id);
        $coupon->delete();
        return redirect()->route('admin.companies.index')->with('success', 'Deleted company');
    }
}
