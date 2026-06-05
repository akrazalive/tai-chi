<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExerciseCourseController extends Controller
{
    public function index()
    {
        $page_heading = "Exercise Courses";
        return view('admin.exercise_courses.index', compact('page_heading'));
    }

    public function show($id)
    {
        $page_heading = "Exercise Course Detail";
        return view('admin.exercise_courses.show', compact('page_heading', 'id'));
    }
}
