console.log('tasks.js loaded');

const modal = document.getElementById('task-modal');
const modalTitle = modal?.querySelector('.modal-header h2');
const modalBody = modal?.querySelector('.modal-body');
const searchInput = document.getElementById('search');

let controller = null;
let timeoutId = null;

async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = 'Confirm Deletion';
    modalBody.innerHTML = '<p>Loading...</p>';
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    try {
        const response = await fetch(`/tasks/${id}/delete`, {
            headers: {
                Accept: 'text/html',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error(`Server returned ${response.status}`);
        }

        modalBody.innerHTML = await response.text();
    } catch (error) {
        console.error(error);
        modalBody.innerHTML = '<p>Failed to load delete confirmation.</p>';
    }
}

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById('delete-confirmation');
    const token = form.querySelector('input[name="_token"]').value;

    button.disabled = true;
    button.textContent = 'Deleting...';

    try {
        const response = await fetch(`/tasks/${id}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': token,
            },
        });

        if (!response.ok) {
            throw new Error(`Server returned ${response.status}`);
        }

        modal.classList.remove('flex');
        modal.classList.add('hidden');
        await searchTaskRequest();
    } catch (error) {
        console.error(error);
        alert('Could not delete the task. Please try again.');
    } finally {
        button.disabled = false;
        button.textContent = 'Yes, Delete';
    }
}

function renderTable(tasks) {
    const grid = document.getElementById('task-grid');
    grid.replaceChildren();

    if (tasks.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'col-span-full py-10 text-center text-slate-500';
        const heading = document.createElement('h3');
        heading.className = 'mb-1 text-lg font-semibold text-slate-700';
        heading.textContent = 'No tasks found';
        const message = document.createElement('p');
        message.textContent = 'Try a different search term.';
        empty.append(heading, message);
        grid.appendChild(empty);
        return;
    }

    tasks.forEach((task) => {
        const article = document.createElement('article');
        article.className = 'flex h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm';

        const title = document.createElement('h2');
        title.className = 'mb-2 text-lg font-bold text-slate-900';
        title.textContent = task.title;

        const description = document.createElement('p');
        description.className = 'mb-4 line-clamp-3 min-h-12 text-sm leading-relaxed text-slate-600';
        description.textContent = task.description || 'No description provided.';

        const statusClasses = task.status === 'completed'
            ? 'bg-green-100 text-green-800'
            : task.status === 'in_progress'
                ? 'bg-blue-100 text-blue-800'
                : 'bg-amber-100 text-amber-800';

        const meta = document.createElement('div');
        meta.className = 'mb-5 mt-auto flex items-center justify-between gap-3';
        const badge = document.createElement('span');
        badge.className = `inline-flex rounded-full px-3 py-1 text-xs font-semibold ${statusClasses}`;
        badge.textContent = task.status_label;
        const due = document.createElement('span');
        due.className = 'text-xs text-slate-500';
        due.textContent = `Due: ${task.due_date}`;
        meta.append(badge, due);

        const actions = document.createElement('div');
        actions.className = 'flex flex-wrap gap-2 border-t border-slate-100 pt-4';
        const viewLink = document.createElement('a');
        viewLink.href = task.show_url;
        viewLink.className = 'inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50';
        viewLink.textContent = 'View';
        actions.appendChild(viewLink);

        if (task.can_manage) {
            const editLink = document.createElement('a');
            editLink.href = task.edit_url;
            editLink.className = 'inline-flex items-center justify-center rounded-md bg-slate-200 px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-300';
            editLink.textContent = 'Edit';
            actions.appendChild(editLink);

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'ml-auto inline-flex items-center justify-center rounded-md bg-red-100 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-200';
            deleteButton.dataset.id = task.id;
            deleteButton.textContent = 'Delete';
            deleteButton.addEventListener('click', () => openDeleteModal(deleteButton));
            actions.appendChild(deleteButton);
        }

        article.append(title, description, meta, actions);
        grid.appendChild(article);
    });
}

function renderPagination(pagination) {
    const container = document.getElementById('task-pagination');
    container.replaceChildren();

    if (pagination.last_page <= 1) {
        return;
    }

    const nav = document.createElement('nav');
    nav.setAttribute('aria-label', 'Pagination');

    for (let page = 1; page <= pagination.last_page; page += 1) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50';
        button.textContent = page;
        button.dataset.page = page;

        if (page === pagination.current_page) {
            button.disabled = true;
        }

        nav.appendChild(button);
    }

    container.appendChild(nav);
}

async function searchTaskRequest(page = 1) {
    if (controller) {
        controller.abort();
    }

    controller = new AbortController();

    const searchTerm = searchInput.value;
    const params = new URLSearchParams({
        search: searchTerm,
        page: String(page),
    });

    try {
        const response = await fetch(`/tasks?${params}`, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: controller.signal,
        });

        if (!response.ok) {
            throw new Error(`Server returned ${response.status}`);
        }

        const data = await response.json();
        renderTable(data.tasks);
        renderPagination(data.pagination);
    } catch (error) {
        if (error.name !== 'AbortError') {
            console.error(error);
        }
    }
}

if (searchInput) {
    searchInput.addEventListener('input', () => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => searchTaskRequest(1), 300);
    });
}

document.addEventListener('click', (event) => {
    if (
        event.target.closest('.modal-close, [data-modal-close]') ||
        event.target === modal
    ) {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }

    const pageButton = event.target.closest('#task-pagination button[data-page]');
    if (pageButton) {
        searchTaskRequest(Number(pageButton.dataset.page));
    }
});

window.openDeleteModal = openDeleteModal;
window.confirmDelete = confirmDelete;
