@extends('layouts.app')

@section('title', $course->name)
@section('eyebrow', 'COURSE CATALOGUE / PROGRAM')
@section('heading', $course->name)
@section('subheading')
    Course record · {{ $course->duration }} weeks
@endsection

@section('content')
    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex flex-col gap-3 border-b border-gray-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.index') }}"><span aria-hidden="true">&larr;</span> All courses</a>
            <div class="flex flex-wrap gap-3">
                <a class="inline-flex rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('courses.edit', $course) }}">Edit course</a>
                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Remove this course?')">
                    @csrf
                    @method('DELETE')
                    <button class="cursor-pointer rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700" type="submit">Delete</button>
                </form>
            </div>
        </div>

        <div class="mt-5 flex items-center gap-4">
            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-violet-100 text-xl font-bold text-violet-700">{{ mb_strtoupper(mb_substr($course->name, 0, 1)) }}</span>
            <div><p class="text-xs font-bold uppercase tracking-widest text-gray-400">COURSE OVERVIEW</p><h2 class="mt-1 text-xl font-bold text-gray-950">{{ $course->name }}</h2><p class="mt-1 text-sm text-gray-500">{{ $course->duration }} weeks · {{ $course->difficulty }}</p></div>
        </div>

        <div class="mt-5 rounded-md bg-gray-50 p-4"><p class="text-xs font-bold uppercase tracking-widest text-gray-400">ABOUT THIS COURSE</p><p class="mt-2 text-sm text-gray-700">{{ $course->description }}</p></div>
        <dl class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-md border border-gray-100 p-4"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Course fee</dt><dd class="mt-1 font-semibold text-gray-900">Rs. {{ number_format((float) $course->fee, 2) }}</dd></div>
            <div class="rounded-md border border-gray-100 p-4"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Availability</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd></div>
            <div class="rounded-md border border-gray-100 p-4"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Record created</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->created_at->format('F j, Y') }}</dd></div>
            <div class="rounded-md border border-gray-100 p-4"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Last updated</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->updated_at->format('F j, Y') }}</dd></div>
        </dl>
    </section>
@endsection
