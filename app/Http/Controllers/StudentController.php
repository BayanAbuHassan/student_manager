<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // إظهار كل الطلاب
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // إظهار نموذج إضافة طالب
    public function create()
    {
        return view('students.create');
    }

    // تخزين طالب جديد
    public function store(Request $request)
    {
        Student::create($request->all());
        return redirect()->route('students.index');
    }

    // إظهار نموذج تعديل طالب
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // تحديث بيانات الطالب
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());
        return redirect()->route('students.index');
    }

    // حذف الطالب
    public function destroy($id)
    {
        Student::destroy($id);
        return redirect()->route('students.index');
    }
}
