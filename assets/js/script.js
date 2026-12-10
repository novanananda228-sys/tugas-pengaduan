document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            if (!window.confirm(element.dataset.confirm)) event.preventDefault();
        });
    });

    document.querySelectorAll('.file-drop input[type="file"]').forEach((input) => {
        const dropArea = input.closest('.file-drop');
        const fileName = dropArea.querySelector('[data-file-name]');
        const showName = () => {
            fileName.textContent = input.files.length ? input.files[0].name : 'Belum ada file dipilih';
        };
        input.addEventListener('change', showName);
        ['dragenter', 'dragover'].forEach((eventName) => {
            dropArea.addEventListener(eventName, (event) => {
                event.preventDefault();
                dropArea.classList.add('is-dragging');
            });
        });
        ['dragleave', 'drop'].forEach((eventName) => {
            dropArea.addEventListener(eventName, (event) => {
                event.preventDefault();
                dropArea.classList.remove('is-dragging');
            });
        });
        dropArea.addEventListener('drop', (event) => {
            if (!event.dataTransfer.files.length) return;
            input.files = event.dataTransfer.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    document.querySelectorAll('main .table').forEach((table) => {
        if (table.dataset.noTools === 'true') return;
        const wrapper = table.closest('.table-responsive');
        if (!wrapper || !table.tBodies.length) return;
        const card = table.closest('.card') || wrapper.parentElement;
        const rows = Array.from(table.tBodies[0].rows).filter((row) => !row.querySelector('.empty-state'));
        const emptyRow = Array.from(table.tBodies[0].rows).find((row) => row.querySelector('.empty-state'));
        const headers = Array.from(table.tHead ? table.tHead.rows[0].cells : []);
        const statusIndex = headers.findIndex((cell) => cell.textContent.trim().toLowerCase().includes('status'));
        const typeIndex = headers.findIndex((cell) => cell.textContent.trim().toLowerCase().includes('jenis'));
        const hasServerFilters = Boolean(card.querySelector('.table-server-filters'));
        const pageSize = 8;
        let currentPage = 1;
        let filteredRows = rows;

        const toolbar = document.createElement('div');
        toolbar.className = 'table-tools';
        if (!hasServerFilters) {
            const search = document.createElement('input');
            search.className = 'form-control';
            search.type = 'search';
            search.placeholder = 'Cari data...';
            search.setAttribute('aria-label', 'Cari dalam tabel');
            toolbar.appendChild(search);

            const filters = [];
            [[statusIndex, 'Semua status'], [typeIndex, 'Semua jenis surat']].forEach(([index, placeholder]) => {
                if (index < 0) return;
                const select = document.createElement('select');
                select.className = 'form-select';
                select.setAttribute('aria-label', placeholder);
                select.add(new Option(placeholder, ''));
                const values = [...new Set(rows.map((row) => row.cells[index]?.textContent.trim()).filter(Boolean))].sort();
                values.forEach((value) => select.add(new Option(value, value)));
                toolbar.appendChild(select);
                filters.push({ index, select });
            });

            const applyFilters = () => {
                const term = search.value.trim().toLowerCase();
                filteredRows = rows.filter((row) => {
                    const matchesSearch = !term || row.textContent.toLowerCase().includes(term);
                    const matchesSelects = filters.every(({ index, select }) => !select.value || row.cells[index]?.textContent.trim() === select.value);
                    return matchesSearch && matchesSelects;
                });
                currentPage = 1;
                render();
            };
            search.addEventListener('input', applyFilters);
            filters.forEach(({ select }) => select.addEventListener('change', applyFilters));
        } else {
            filteredRows = rows;
        }

        const pagination = document.createElement('div');
        pagination.className = 'table-pagination';
        const info = document.createElement('span');
        const actions = document.createElement('div');
        actions.className = 'd-flex align-items-center gap-2';
        const previous = document.createElement('button');
        previous.type = 'button';
        previous.className = 'btn btn-light btn-sm';
        previous.textContent = 'Sebelumnya';
        const next = document.createElement('button');
        next.type = 'button';
        next.className = 'btn btn-light btn-sm';
        next.textContent = 'Berikutnya';
        actions.append(previous, next);
        pagination.append(info, actions);
        if (toolbar.childElementCount) wrapper.parentElement.insertBefore(toolbar, wrapper);
        wrapper.parentElement.insertBefore(pagination, wrapper.nextSibling);

        const render = () => {
            const pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const start = (currentPage - 1) * pageSize;
            const visibleRows = new Set(filteredRows.slice(start, start + pageSize));
            rows.forEach((row) => {
                row.hidden = !visibleRows.has(row);
            });
            if (emptyRow) emptyRow.hidden = filteredRows.length !== 0;
            info.textContent = filteredRows.length
                ? `Menampilkan ${start + 1}–${Math.min(start + pageSize, filteredRows.length)} dari ${filteredRows.length} data`
                : 'Tidak ada data yang cocok';
            previous.disabled = currentPage <= 1;
            next.disabled = currentPage >= pageCount;
        };

        previous.addEventListener('click', () => {
            currentPage -= 1;
            render();
        });
        next.addEventListener('click', () => {
            currentPage += 1;
            render();
        });
        render();
    });
});
