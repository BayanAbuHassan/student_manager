<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // عرض كل الكورسات
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    // صفحة إضافة كورس جديد
    public function create()
    {
        return view('courses.create');
    }

    // تخزين كورس جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Course::create($request->all());
        return redirect()->route('courses.index');
    }

    // صفحة تعديل كورس
    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    // تحديث بيانات كورس
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $course = Course::findOrFail($id);
        $course->update($request->all());
        return redirect()->route('courses.index');
    }

    // حذف كورس
    public function destroy($id)
    {
        Course::destroy($id);
        return redirect()->route('courses.index');
    }
}
