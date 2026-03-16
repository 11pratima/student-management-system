<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Course;

class StudentController extends Controller
{

public function index(Request $request)
{

$search = $request->search;

$students = Student::with('course')
->when($search,function($query,$search){

$query->where('name','like',"%$search%")
->orWhere('student_id','like',"%$search%");

})
->paginate(5);

return view('students.index',compact('students'));

}

public function create()
{

$courses = Course::all();

return view('students.create',compact('courses'));

}

public function store(Request $request)
{

Student::create($request->all());

return redirect('/students');

}

public function edit(Student $student)
{

$courses = Course::all();

return view('students.edit',compact('student','courses'));

}

public function update(Request $request,Student $student)
{

$student->update($request->all());

return redirect('/students');

}

public function destroy(Student $student)
{

$student->delete();

return back();

}

}