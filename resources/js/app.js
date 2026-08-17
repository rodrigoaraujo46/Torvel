const taskList = document.getElementById('task-list');
const sentinel = document.getElementById('load-more-sentinel');

if (taskList && sentinel && 'IntersectionObserver' in window) {
    let loading = false;

    const observer = new IntersectionObserver(async (entries) => {
        const entry = entries[0];

        if (!entry.isIntersecting || loading || taskList.dataset.hasMore !== 'true') {
            return;
        }

        const nextUrl = taskList.dataset.nextUrl;

        if (!nextUrl) {
            return;
        }

        loading = true;

        try {
            const response = await fetch(nextUrl, {
                headers: {
                    Accept: 'text/html',
                    'X-Load-More': 'true',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                return;
            }

            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const nextList = doc.getElementById('task-list');

            if (!nextList) {
                return;
            }

            nextList.querySelectorAll('.card').forEach((card) => {
                taskList.appendChild(card);
            });

            taskList.dataset.nextUrl = nextList.dataset.nextUrl ?? '';
            taskList.dataset.hasMore = nextList.dataset.hasMore ?? 'false';
        } catch (error) {
            console.error('Failed to load more tasks:', error);
        } finally {
            loading = false;
        }
    }, {
        rootMargin: '300px',
    });

    observer.observe(sentinel);
}

function updateCounts(counts) {
    if (!counts || !Number.isFinite(counts.total)) {
        return;
    }

    const text = document.getElementById('task-counts-text');
    const percent = document.getElementById('task-counts-percent');
    const progress = document.getElementById('task-counts-progress');

    if (text) {
        text.textContent = `${counts.done} of ${counts.total} completed`;
    }

    if (percent) {
        percent.textContent = counts.total > 0
            ? `${Math.round((counts.done / counts.total) * 100)}%`
            : '0%';
    }

    if (progress) {
        progress.value = counts.done;
        progress.max = counts.total;
    }
}

function maybeShowEmptyState() {
    const list = document.getElementById('task-list');
    const template = document.getElementById('task-empty-template');

    if (!list || !template || list.querySelectorAll('.card').length > 0) {
        return;
    }

    if (list.dataset.hasMore === 'true') {
        return;
    }

    list.appendChild(template.content.cloneNode(true));
}

async function toggleTask(form) {
    const checkbox = form.querySelector('input[type="checkbox"]');

    if (checkbox.disabled) {
        return;
    }

    checkbox.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
            },
            body: new FormData(form),
        });

        if (!response.ok) {
            throw new Error(`Toggle failed with status ${response.status}`);
        }

        const data = await response.json();

        const card = form.closest('.card');

        if (card) {
            const status = document.querySelector('select[name="status"]')?.value ?? 'all';
            const removed = (status === 'done' && !data.completed)
                || (status === 'pending' && data.completed);

            if (removed) {
                card.remove();
                maybeShowEmptyState();
            } else {
                const scrollY = window.scrollY;

                checkbox.blur();
                card.outerHTML = data.card;

                requestAnimationFrame(() => {
                    window.scrollTo(0, scrollY);
                });
            }
        }

        updateCounts(data.counts);
    } catch (error) {
        console.error('Failed to toggle task:', error);
        window.location.reload();
    }
}

document.addEventListener('change', (event) => {
    const checkbox = event.target.closest('input[type="checkbox"]');

    if (!checkbox) {
        return;
    }

    const form = checkbox.closest('form[data-toggle-task]');

    if (!form) {
        return;
    }

    event.stopPropagation();

    toggleTask(form);
}, true);
