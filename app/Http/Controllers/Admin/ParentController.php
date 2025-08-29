<?php

namespace App\Http\Controllers\Admin;

use App\Models\Father;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ParentController extends Controller
{
    public function index()
    {
        $data = Father::whereNull('code')->paginate();

        return view('admin.pages.parents.index', compact('data'));
    }

    public function show($id)
    {
        $father = Father::with('children.courses')->findOrFail($id);
        return view('admin.pages.parents.show', compact('father'));
    }

    public function destroy($id)
    {
        $user = Father::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.parents.index')->with(__('success'), __('Deleted User'));
    }
}
