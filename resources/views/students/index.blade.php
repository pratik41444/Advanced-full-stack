@extends('layouts.app')

@section('title', 'Students')
@section('eyebrow', 'PEOPLE DIRECTORY')
@section('heading', 'Students')
@section('subheading', 'Keep student details organised and close at hand.')

@section('content')
    <section class="content-card">
        <div class="list-toolbar">
            <form class="filter-form" action="{{ route('students.index') }}" method="GET" role="search">
                <label class="sr-only" for="student-search">Search students</label>
                <input id="student-search" class="input search-input" type="search" name="search" value="{{ request('search') }}" placeholder="Search name, email or phone">
                <button class="button button-outline" type="submit">Search</button>
                @if (request('search'))
                    <a class="text-link clear-link" href="{{ route('students.index') }}">Clear</a>
                @endif
            </form>
            <a class="button button-primary" href="{{ route('students.create') }}"><span aria-hidden="true">+</span> Add student</a>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th scope="col">Student</th><th scope="col">Contact</th><th scope="col">Phone</th><th scope="col">Added</th><th scope="col"><span class="sr-only">Actions</span></th></tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>
                                <a class="person-cell" href="{{ route('students.show', $student) }}">
                                    <span class="avatar avatar-teal">{{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}</span>
                                    <span><strong>{{ $student->name }}</strong><small>Student #{{ str_pad((string) $student->id, 4, '0', STR_PAD_LEFT) }}</small></span>
                                </a>
                            </td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>{{ $student->created_at->format('M j, Y') }}</td>
                            <td class="table-actions">
                                <a class="row-action" href="{{ route('students.show', $student) }}">View</a>
                                <a class="row-action" href="{{ route('students.edit', $student) }}">Edit</a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Remove this student?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="row-action row-action-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-state"><span class="empty-mark" aria-hidden="true">S</span><strong>No students found</strong><p>{{ request('search') ? 'Try another search or clear the filter.' : 'Add your first student to start building the directory.' }}</p>@if (! request('search'))<a class="button button-primary" href="{{ route('students.create') }}">Add student</a>@endif</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="pagination-wrap">{{ $students->links() }}</div>
        @endif
    </section>
@endsection
