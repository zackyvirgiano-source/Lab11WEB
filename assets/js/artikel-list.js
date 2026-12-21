(() => {
    'use strict';

    const config = window.ARTIKEL_LIST_CONFIG || {};
    const keywordInput = document.getElementById('keyword-artikel');
    const perPageInput = document.getElementById('jumlah-artikel');
    const tableBody = document.getElementById('daftar-artikel-paginated');
    const pagination = document.getElementById('pagination-artikel');
    const status = document.getElementById('status-artikel');
    if (!keywordInput || !perPageInput || !tableBody || !pagination || !status || !config.apiUrl) return;

    let currentPage = 1;
    let debounceTimer = null;
    let activeController = null;

    function makeCell(value) {
        const cell = document.createElement('td');
        cell.textContent = value == null ? '' : String(value);
        cell.style.padding = '10px';
        cell.style.borderBottom = '1px solid #ddd';
        return cell;
    }

    function renderArticles(items, page, perPage) {
        tableBody.replaceChildren();
        if (!items.length) {
            const row = document.createElement('tr');
            const cell = makeCell('Data tidak ditemukan.');
            cell.colSpan = 5;
            row.append(cell);
            tableBody.append(row);
            return;
        }

        items.forEach((item, index) => {
            const row = document.createElement('tr');
            row.append(makeCell((page - 1) * perPage + index + 1));
            row.append(makeCell(item.judul));
            row.append(makeCell(item.kategori));
            row.append(makeCell(item.status));

            const actions = document.createElement('td');
            actions.style.padding = '10px';
            actions.style.borderBottom = '1px solid #ddd';
            const edit = document.createElement('a');
            edit.href = `${config.baseUrl}/artikel/ubah?id=${encodeURIComponent(item.id)}`;
            edit.textContent = 'Ubah';
            actions.append(edit);
            if (config.isAdmin) {
                actions.append(document.createTextNode(' | '));
                const remove = document.createElement('a');
                remove.href = `${config.baseUrl}/artikel/hapus?id=${encodeURIComponent(item.id)}`;
                remove.textContent = 'Hapus';
                remove.addEventListener('click', (event) => {
                    if (!window.confirm('Yakin ingin menghapus artikel?')) event.preventDefault();
                });
                actions.append(remove);
            }
            row.append(actions);
            tableBody.append(row);
        });
    }

    function renderPagination(info) {
        pagination.replaceChildren();
        if (info.total_pages <= 1) return;

        const previous = document.createElement('button');
        previous.type = 'button';
        previous.textContent = 'Sebelumnya';
        previous.disabled = info.current_page <= 1;
        previous.addEventListener('click', () => loadArticles(info.current_page - 1));

        const label = document.createElement('span');
        label.textContent = `Halaman ${info.current_page} dari ${info.total_pages}`;

        const next = document.createElement('button');
        next.type = 'button';
        next.textContent = 'Berikutnya';
        next.disabled = info.current_page >= info.total_pages;
        next.addEventListener('click', () => loadArticles(info.current_page + 1));

        pagination.append(previous, label, next);
    }

    async function loadArticles(page = 1) {
        currentPage = Math.max(1, page);
        if (activeController) activeController.abort();
        activeController = new AbortController();
        status.textContent = 'Memuat data...';

        const params = new URLSearchParams({
            q: keywordInput.value.trim(),
            page: String(currentPage),
            per_page: perPageInput.value
        });

        try {
            const response = await fetch(`${config.apiUrl}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
                signal: activeController.signal
            });
            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || `HTTP ${response.status}`);
            }
            renderArticles(result.data, result.pagination.current_page, result.pagination.per_page);
            renderPagination(result.pagination);
            status.textContent = `${result.pagination.total} data ditemukan.`;
            currentPage = result.pagination.current_page;
        } catch (error) {
            if (error.name === 'AbortError') return;
            tableBody.replaceChildren();
            const row = document.createElement('tr');
            const cell = makeCell('Data gagal dimuat. Silakan coba lagi.');
            cell.colSpan = 5;
            row.append(cell);
            tableBody.append(row);
            pagination.replaceChildren();
            status.textContent = 'Terjadi kesalahan saat mengambil data.';
            console.error('Gagal memuat artikel:', error);
        }
    }

    keywordInput.addEventListener('input', () => {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(() => loadArticles(1), 350);
    });
    perPageInput.addEventListener('change', () => loadArticles(1));
    loadArticles(1);
})();
