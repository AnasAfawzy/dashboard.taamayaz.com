<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentController extends Controller
{
    public function index()
    {
        $data = User::where('type', '!=', 'admin')
            ->whereNull('code')
            ->paginate();
        return view('admin.pages.students.index', compact('data'));
    }

    public function show($id)
    {
        $student = User::with('courses')->findOrFail($id);
        return view('admin.pages.students.show', compact('student'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.students.index')->with(__('success'), __('Deleted User'));
    }
}
