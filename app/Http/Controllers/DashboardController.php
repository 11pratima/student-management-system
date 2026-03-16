<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;

class DashboardController extends Controller
{

public function index()
{

$students = \App\Models\Student::count();
$courses = \App\Models\Course::count();

$latestStudents = \App\Models\Student::with('course')
->latest()
->take(3)
->get();

return view('dashboard.index', compact(
'students',
'courses',
'latestStudents'
));

}

}
