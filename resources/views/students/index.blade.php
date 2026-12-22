@extends('layouts.app')

@section('title', 'Students')
@section('eyebrow', 'PEOPLE DIRECTORY')
@section('heading', 'Students')
@section('subheading', 'Keep student details organised and close at hand.')

@section('content')
    <section class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <div class="w-full sm:max-w-md" role="search">
                <label class="sr-only" for="student-search">Search students</label>
                <input id="student-search" class="block w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200" type="search" placeholder="Search name, email or phone">
            </div>
            <a class="inline-flex whitespace-nowrap items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('students.create') }}"><span aria-hidden="true" class="mr-1">+</span> Add student</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm">
                <thead class="bg-gray-50">
                    <tr><th class="border-b px-4 py-3 text-left font-semibold text-gray-700" scope="col">Student</th><th class="border-b px-4 py-3 text-left font-semibold text-gray-700" scope="col">Contact</th><th class="border-b px-4 py-3 text-left font-semibold text-gray-700" scope="col">Phone</th><th class="border-b px-4 py-3 text-left font-semibold text-gray-700" scope="col">Added</th><th class="border-b px-4 py-3 text-right font-semibold text-gray-700" scope="col"><span class="sr-only">Actions</span></th></tr>
                </thead>
                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div class="flex items-center justify-between gap-3 border-t border-gray-200 px-4 py-4" id="student-pagination">
            <button class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 disabled:cursor-not-allowed disabled:opacity-50" type="button" id="student-previous" disabled>Previous</button>
            <span id="student-page" aria-live="polite">Page 1</span>
            <button class="cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 disabled:cursor-not-allowed disabled:opacity-50" type="button" id="student-next" disabled>Next</button>
        </div>
    </section>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();
            const search = document.querySelector('#student-search').value;
            const parameters = new URLSearchParams({ search, page: String(page) });

            try {
                const response = await fetch(`{{ route('students.data') }}?${parameters}`, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}.`);
                }

                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Unable to load students.', error);
                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
                document.querySelector('#student-previous').disabled = true;
                document.querySelector('#student-next').disabled = true;
            }
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-10 text-center"><strong class="block text-gray-700">No students found</strong><p class="mt-1 text-sm text-gray-500">Try another search or add your first student.</p></td></tr>';
            }

            return data.students.map(student => {
                const id = encodeURIComponent(student.id);
                const safeId = escapeHtml(student.id);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

                return `
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <a class="flex items-center gap-3 whitespace-nowrap" href="/students/${id}">
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-teal-100 text-sm font-bold text-teal-700">${escapeHtml(String(student.name ?? '').charAt(0).toUpperCase())}</span>
                                <span><strong class="block">${escapeHtml(student.name)}</strong><small class="block text-gray-500">Student #${escapeHtml(String(safeId).padStart(4, '0'))}</small></span>
                            </a>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.created_at)}</td>
                        <td class="flex items-center justify-end gap-2 whitespace-nowrap px-4 py-3">
                            <a class="font-medium text-blue-600 hover:text-blue-800" href="/students/${id}">View</a>
                            <a class="font-medium text-gray-600 hover:text-gray-900" href="/students/${id}/edit">Edit</a>
                            <form action="/students/${id}" method="POST" onsubmit="return confirm('Remove this student?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="cursor-pointer font-medium text-red-600 hover:text-red-800" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            }).join('');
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

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage} of ${lastPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);

            document.querySelector('#student-next').addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            document.querySelector('#student-previous').addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            document.querySelector('#student-search').addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
            });
        });
    </script>
@endsection
