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
    modal.classList.add('open');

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

        modal.classList.remove('open');
        await searchTaskRequest();
    } catch (error) {
        console.error(error);
        alert('Could not delete the task. Please try again.');
    } finally {
        button.disabled = false;
        button.textContent = 'Yes, Delete';
    }
}

function createCell(text) {
    const td = document.createElement('td');
    td.textContent = text;
    return td;
}

function renderTable(tasks) {
    const tbody = document.querySelector('table tbody');
    tbody.replaceChildren();

    if (tasks.length === 0) {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 4;

        const empty = document.createElement('div');
        empty.className = 'empty-state';

        const heading = document.createElement('h3');
        heading.textContent = 'No tasks found';

        const message = document.createElement('p');
        message.textContent = 'Try a different search term.';

        empty.append(heading, message);
        td.appendChild(empty);
        tr.appendChild(td);
        tbody.appendChild(tr);
        return;
    }

    tasks.forEach((task) => {
        const tr = document.createElement('tr');

        const titleCell = document.createElement('td');
        const title = document.createElement('strong');
        title.textContent = task.title;
        titleCell.appendChild(title);

        const statusCell = document.createElement('td');
        const badge = document.createElement('span');
        badge.className = `badge badge-${task.status}`;
        badge.textContent = task.status_label;
        statusCell.appendChild(badge);

        const actions = document.createElement('td');
        const actionGroup = document.createElement('div');
        actionGroup.className = 'actions';

        const viewLink = document.createElement('a');
        viewLink.href = task.show_url;
        viewLink.className = 'btn btn-outline';
        viewLink.textContent = 'View';
        actionGroup.appendChild(viewLink);

        if (task.can_manage) {
            const editLink = document.createElement('a');
            editLink.href = task.edit_url;
            editLink.className = 'btn btn-secondary';
            editLink.textContent = 'Edit';
            actionGroup.appendChild(editLink);

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'btn btn-danger';
            deleteButton.dataset.id = task.id;
            deleteButton.textContent = 'Delete';
            deleteButton.addEventListener('click', () => openDeleteModal(deleteButton));
            actionGroup.appendChild(deleteButton);
        }

        actions.appendChild(actionGroup);
        tr.append(titleCell, statusCell, createCell(task.due_date), actions);
        tbody.appendChild(tr);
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
        button.className = 'btn btn-outline';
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
        modal.classList.remove('open');
    }

    const pageButton = event.target.closest('#task-pagination button[data-page]');
    if (pageButton) {
        searchTaskRequest(Number(pageButton.dataset.page));
    }
});

window.openDeleteModal = openDeleteModal;
window.confirmDelete = confirmDelete;
