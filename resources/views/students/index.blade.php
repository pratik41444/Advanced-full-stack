@extends('layouts.app')

@section('title', 'Students')
@section('eyebrow', 'PEOPLE DIRECTORY')
@section('heading', 'Students')
@section('subheading', 'Keep student details organised and close at hand.')

@section('content')
    <section class="content-card">
        <div class="list-toolbar">
            <div class="filter-form" role="search">
                <label class="sr-only" for="student-search">Search students</label>
                <input id="student-search" class="input search-input" type="search" placeholder="Search name, email or phone">
            </div>
            <a class="button button-primary" href="{{ route('students.create') }}"><span aria-hidden="true">+</span> Add student</a>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th scope="col">Student</th><th scope="col">Contact</th><th scope="col">Phone</th><th scope="col">Added</th><th scope="col"><span class="sr-only">Actions</span></th></tr>
                </thead>
                <tbody id="student-table-body"></tbody>
            </table>
        </div>

        <div class="pagination-wrap" id="student-pagination">
            <button class="button button-outline" type="button" id="student-previous" disabled>Previous</button>
            <span id="student-page" aria-live="polite">Page 1</span>
            <button class="button button-outline" type="button" id="student-next" disabled>Next</button>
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
                return '<tr><td colspan="5"><div class="empty-state"><span class="empty-mark" aria-hidden="true">S</span><strong>No students found</strong><p>Try another search or add your first student.</p></div></td></tr>';
            }

            return data.students.map(student => {
                const id = encodeURIComponent(student.id);
                const safeId = escapeHtml(student.id);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

                return `
                    <tr>
                        <td>
                            <a class="person-cell" href="/students/${id}">
                                <span class="avatar avatar-teal">${escapeHtml(String(student.name ?? '').charAt(0).toUpperCase())}</span>
                                <span><strong>${escapeHtml(student.name)}</strong><small>Student #${escapeHtml(String(safeId).padStart(4, '0'))}</small></span>
                            </a>
                        </td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>${escapeHtml(student.created_at)}</td>
                        <td class="table-actions">
                            <a class="row-action" href="/students/${id}">View</a>
                            <a class="row-action" href="/students/${id}/edit">Edit</a>
                            <form action="/students/${id}" method="POST" onsubmit="return confirm('Remove this student?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="row-action row-action-danger" type="submit">Delete</button>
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
