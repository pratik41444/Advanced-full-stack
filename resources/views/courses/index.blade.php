@extends('layouts.app')

@section('title', 'Courses')
@section('eyebrow', 'LEARNING CATALOGUE')
@section('heading', 'Courses')
@section('subheading', 'Shape your course catalogue and keep every program up to date.')

@section('content')
    <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <form class="flex flex-col gap-2 sm:flex-row sm:flex-wrap" action="{{ route('courses.index') }}" method="GET" role="search">
                <label class="sr-only" for="course-search">Search courses</label>
                <input id="course-search" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 sm:w-48" type="search" name="search" value="{{ request('search') }}" placeholder="Search courses">
                <label class="sr-only" for="course-difficulty">Filter by difficulty</label>
                <select id="course-difficulty" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm sm:w-auto" name="difficulty">
                    <option value="">All levels</option>
                    @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                        <option value="{{ $difficulty }}" @selected(request('difficulty') === $difficulty)>{{ $difficulty }}</option>
                    @endforeach
                </select>
                <label class="sr-only" for="course-status">Filter by status</label>
                <select id="course-status" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm sm:w-auto" name="status">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
                <button class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" type="submit">Apply</button>
                @if (request()->hasAny(['search', 'difficulty', 'status']))
                    <a class="px-2 py-2 text-sm font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.index') }}">Clear</a>
                @endif
            </form>
            <a class="inline-flex whitespace-nowrap items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.create') }}"><span aria-hidden="true" class="mr-1">+</span> Add course</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm">
                <thead class="bg-gray-50">
                    <tr><th class="border-b px-4 py-3 text-left font-semibold text-gray-700" scope="col">Course</th><th class="border-b px-4 py-3 text-left font-semibold text-gray-700" scope="col">Duration</th><th class="border-b px-4 py-3 text-left font-semibold text-gray-700" scope="col">Fee</th><th class="border-b px-4 py-3 text-left font-semibold text-gray-700" scope="col">Level</th><th class="border-b px-4 py-3 text-left font-semibold text-gray-700" scope="col">Status</th><th class="border-b px-4 py-3 text-right font-semibold text-gray-700" scope="col"><span class="sr-only">Actions</span></th></tr>
                </thead>
                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <a class="flex items-center gap-3 whitespace-nowrap" href="{{ route('courses.show', $course) }}">
                                    <span class="grid h-9 w-9 place-items-center rounded-full bg-violet-100 text-sm font-bold text-violet-700">{{ mb_strtoupper(mb_substr($course->name, 0, 1)) }}</span>
                                    <span><strong class="block">{{ $course->name }}</strong><small class="block max-w-80 text-gray-500">{{ \Illuminate\Support\Str::limit($course->description, 58) }}</small></span>
                                </a>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">{{ $course->difficulty }}</span></td>
                            <td class="px-4 py-3"><span class="rounded-full {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }} px-2 py-1 text-xs font-medium">{{ $course->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="flex items-center justify-end gap-2 whitespace-nowrap px-4 py-3">
                                <a class="font-medium text-blue-600 hover:text-blue-800" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="font-medium text-gray-600 hover:text-gray-900" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Remove this course?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cursor-pointer font-medium text-red-600 hover:text-red-800" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center"><strong class="block text-gray-700">No courses found</strong><p class="mt-1 text-sm text-gray-500">{{ request()->hasAny(['search', 'difficulty', 'status']) ? 'Try another search or clear the filters.' : 'Add your first course to start building the catalogue.' }}</p>@unless (request()->hasAny(['search', 'difficulty', 'status']))<a class="mt-4 inline-flex rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.create') }}">Add course</a>@endunless</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($courses->hasPages())
            <div class="border-t border-gray-200 px-4 py-4">{{ $courses->links() }}</div>
        @endif
    </section>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchUrl = @json(route('courses.search'));
        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            const parameters = new URLSearchParams({
                search,
                difficulty: document.querySelector('#course-difficulty').value,
                status: document.querySelector('#course-status').value,
            });

            try {
                const response = await fetch(`${courseSearchUrl}?${parameters}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}.`);
                }

                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="6">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Unable to search courses.', error);
                courseResults.innerHTML = '<tr><td colspan="6">Unable to load courses. Please try again.</td></tr>';
            }
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[character]);
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const courseId = encodeURIComponent(course.id);
            const safeId = escapeHtml(course.id);
            const name = escapeHtml(course.name);
            const courseDescription = String(course.description ?? '');
            const description = escapeHtml(courseDescription.length > 58
                ? `${courseDescription.slice(0, 55)}...`
                : courseDescription);
            const difficulty = escapeHtml(course.difficulty);
            const isActive = Boolean(course.is_active);

            return `
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <a class="flex items-center gap-3 whitespace-nowrap" href="/courses/${courseId}">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-violet-100 text-sm font-bold text-violet-700">${escapeHtml(String(course.name ?? '').charAt(0).toUpperCase())}</span>
                            <span><strong class="block">${name}</strong><small class="block max-w-80 text-gray-500">${description}</small></span>
                        </a>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3"><span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-700">${difficulty}</span></td>
                    <td class="px-4 py-3"><span class="rounded-full ${isActive ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'} px-2 py-1 text-xs font-medium">${isActive ? 'Active' : 'Inactive'}</span></td>
                    <td class="flex items-center justify-end gap-2 whitespace-nowrap px-4 py-3">
                        <a class="font-medium text-blue-600 hover:text-blue-800" href="/courses/${courseId}">View</a>
                        <a class="font-medium text-gray-600 hover:text-gray-900" href="/courses/${courseId}/edit">Edit</a>
                        <form action="/courses/${courseId}" method="POST" onsubmit="return confirm('Remove this course?')">
                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="cursor-pointer font-medium text-red-600 hover:text-red-800" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
@endsection
