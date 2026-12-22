@extends('layouts.app')

@section('title', $student->name)
@section('eyebrow', 'STUDENT DIRECTORY / PROFILE')
@section('heading', $student->name)
@section('subheading')
    Student record · #{{ str_pad((string) $student->id, 4, '0', STR_PAD_LEFT) }}
@endsection

@section('content')
    <section class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex flex-col gap-3 border-b border-gray-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('students.index') }}"><span aria-hidden="true">&larr;</span> All students</a>
            <div class="flex flex-wrap gap-3">
                <a class="inline-flex rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('students.edit', $student) }}">Edit profile</a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Remove this student?')">
                    @csrf
                    @method('DELETE')
                    <button class="cursor-pointer rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700" type="submit">Delete</button>
                </form>
            </div>
        </div>

        <div class="mt-5 flex items-center gap-4">
            <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-teal-100 text-xl font-bold text-teal-700">{{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}</span>
            <div><p class="text-xs font-bold uppercase tracking-widest text-gray-400">STUDENT PROFILE</p><h2 class="mt-1 text-xl font-bold text-gray-950">{{ $student->name }}</h2><p class="mt-1 text-sm text-gray-500">{{ $student->email }}</p></div>
        </div>

        <dl class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-md border border-gray-100 p-4"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Phone number</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</dd></div>
            <div class="rounded-md border border-gray-100 p-4"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Date of birth</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->date_of_birth?->format('F j, Y') ?? 'Not provided' }}</dd></div>
            <div class="rounded-md border border-gray-100 p-4"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Age</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd></div>
            <div class="rounded-md border border-gray-100 p-4 md:col-span-2"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Address</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->address ?: 'Not provided' }}</dd></div>
            <div class="rounded-md border border-gray-100 p-4"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Record created</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->created_at->format('F j, Y') }}</dd></div>
            <div class="rounded-md border border-gray-100 p-4"><dt class="text-xs font-medium uppercase tracking-wide text-gray-500">Last updated</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->updated_at->format('F j, Y') }}</dd></div>
        </dl>
    </section>
@endsection
