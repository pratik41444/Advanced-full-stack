<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'studentCount' => Student::count(),
            'courseCount' => Course::count(),
            'recentStudents' => Student::query()->latest('created_at')->limit(5)->get(),
            'recentCourses' => Course::query()->latest('created_at')->limit(5)->get(),
        ]);
    }
}
