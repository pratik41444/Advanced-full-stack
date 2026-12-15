<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'difficulty' => ['nullable', Rule::in(['Easy', 'Medium', 'Hard'])],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $courses = Course::query()
            ->when($request->user()->role !== 'admin', function (Builder $query) use ($request): void {
                $query->where('user_id', $request->user()->id);
            })
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($filters['difficulty'] ?? null, function (Builder $query, string $difficulty): void {
                $query->where('difficulty', $difficulty);
            })
            ->when($filters['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function search(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'difficulty' => ['nullable', Rule::in(['Easy', 'Medium', 'Hard'])],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $courses = Course::query()
            ->when($request->user()->role !== 'admin', function (Builder $query) use ($request): void {
                $query->where('user_id', $request->user()->id);
            })
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($filters['difficulty'] ?? null, function (Builder $query, string $difficulty): void {
                $query->where('difficulty', $difficulty);
            })
            ->when($filters['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('name')
            ->orderBy('id')
            ->get(['id', 'name', 'description', 'duration', 'fee', 'difficulty', 'is_active']);

        return response()->json($courses);
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course added successfully.');
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);
        $course->update($request->validated());

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course details updated.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course removed.');
    }
}
