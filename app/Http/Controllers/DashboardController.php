<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if (! $user) {
            return view('dashboard', [
                'studentCount' => 0,
                'courseCount' => 0,
                'recentStudents' => collect(),
                'recentCourses' => collect(),
            ]);
        }

        $courses = Course::query()
            ->when($user->role !== 'admin', function ($query) use ($user): void {
                $query->where('user_id', $user->id);
            });

        return view('dashboard', [
            'studentCount' => Student::count(),
            'courseCount' => (clone $courses)->count(),
            'recentStudents' => Student::query()->latest('created_at')->limit(5)->get(),
            'recentCourses' => (clone $courses)->latest('created_at')->limit(5)->get(),
        ]);
    }
}
