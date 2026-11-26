<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = DB::table('courses')->get();

        return view('welcome', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100'
        ]);

        DB::table('courses')->insert([
            'name' => $request->input('name'),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/');
    }

    public function edit($id)
    {
        $editingCourse = Course::findOrFail($id);

        $courses = DB::table('courses')->get();

        return view('welcome', compact('courses', 'editingCourse'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:courses,id',
            'name' => 'required|string|max:100'
        ]);

        $course = Course::findOrFail($request->input('id'));

        $course->name = $request->input('name');

        $course->save();

        return redirect('/');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);

        $course->delete();

        return redirect('/');
    }
}
