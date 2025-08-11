export default class Paginator {
    constructor({ containerSelector, itemsPerPage = 6, paginationWrapper, infoSelector }) {
        this.container = document.querySelector(containerSelector);
        if (!this.container) {
            throw new Error(`Container element not found for selector: ${containerSelector}`);
        }

        this.itemsPerPage = itemsPerPage;
        this.paginationWrapper = document.querySelector(paginationWrapper);
        this.infoBox = document.querySelector(infoSelector);
        this.currentPage = 1;

        this.updateItems();
    }

    // Recalculate the item list and page count
    updateItems() {
        this.items = Array.from(this.container.querySelectorAll('.list-item'))
            .filter(item => item.style.display !== 'none'); // only visible
        this.totalItems = this.items.length;
        this.totalPages = Math.max(1, Math.ceil(this.totalItems / this.itemsPerPage));

        // Reset to first page if current page > total pages
        if (this.currentPage > this.totalPages) {
            this.currentPage = 1;
        }

        this.showPage(this.currentPage);
    }

    showPage(page) {
        const start = (page - 1) * this.itemsPerPage;
        const end = page * this.itemsPerPage;

        this.items.forEach((item, index) => {
            item.style.display = (index >= start && index < end) ? '' : 'none';
        });

        this.currentPage = page;
        this.renderInfo();
        this.renderPagination();
    }

    renderInfo() {
        const start = (this.currentPage - 1) * this.itemsPerPage + 1;
        const end = Math.min(this.currentPage * this.itemsPerPage, this.totalItems);

        if (this.totalItems === 0) {
            this.infoBox.innerHTML = `No employees found`;
        } else {
            this.infoBox.innerHTML = `Showing ${start} to ${end} of ${this.totalItems} employees`;
        }
    }

    renderPagination() {
        const ul = document.createElement('ul');
        ul.className = 'pagination';

        const makeButton = (label, idx, disabled = false, active = false, aria = '', classes = '') => {
            const li = document.createElement('li');
            li.className = `dt-paging-button page-item${disabled ? ' disabled' : ''}${active ? ' active' : ''}`;

            const btn = document.createElement('button');
            btn.className = `page-link ${classes}`;
            btn.type = 'button';
            btn.setAttribute('role', 'link');
            btn.setAttribute('data-dt-idx', idx);
            btn.setAttribute('aria-controls', 'dataTable');
            if (aria) btn.setAttribute('aria-label', aria);
            if (active) btn.setAttribute('aria-current', 'page');
            if (disabled) btn.setAttribute('aria-disabled', 'true');
            btn.innerText = label;

            if (!disabled && !active) {
                btn.addEventListener('click', () => {
                    if (idx === 'first') this.showPage(1);
                    else if (idx === 'previous') this.showPage(this.currentPage - 1);
                    else if (idx === 'next') this.showPage(this.currentPage + 1);
                    else if (idx === 'last') this.showPage(this.totalPages);
                    else this.showPage(Number(idx));
                });
            }

            li.appendChild(btn);
            return li;
        };

        ul.appendChild(makeButton('«', 'first', this.currentPage === 1, false, 'First', 'first'));
        ul.appendChild(makeButton('‹', 'previous', this.currentPage === 1, false, 'Previous', 'previous'));

        for (let i = 1; i <= this.totalPages; i++) {
            ul.appendChild(makeButton(i, i, false, i === this.currentPage));
        }

        ul.appendChild(makeButton('›', 'next', this.currentPage === this.totalPages, false, 'Next', 'next'));
        ul.appendChild(makeButton('»', 'last', this.currentPage === this.totalPages, false, 'Last', 'last'));

        this.paginationWrapper.innerHTML = '';

        const container = document.createElement('div');
        container.className = 'row mt-2 justify-content-between';

        container.innerHTML = `
            <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
                <div class="dt-info" aria-live="polite" id="dataTable_info" role="status">${this.infoBox.innerHTML}</div>
            </div>
            <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto ms-auto">
                <div class="dt-paging">
                    <nav aria-label="pagination"></nav>
                </div>
            </div>
        `;

        container.querySelector('nav').appendChild(ul);
        this.paginationWrapper.appendChild(container);
    }
}
