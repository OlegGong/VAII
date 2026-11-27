class PlayerTable {
    constructor(table, controls, countElement) {
        this.table = table;
        this.controls = controls;
        this.countElement = countElement;
        this.body = table.tBodies[0];
        this.rows = Array.from(this.body.querySelectorAll('tr:not([data-player-empty])'));
        this.emptyRow = this.body.querySelector('[data-player-empty]');
        this.searchInput = controls.querySelector('[data-player-search]');
        this.positionSelect = controls.querySelector('[data-player-position]');
        this.teamSelect = controls.querySelector('[data-player-team]');
        this.resetButton = controls.querySelector('[data-player-reset]');
        this.sortButtons = Array.from(table.querySelectorAll('[data-player-sort]'));
        this.defaultOrder = new Map(this.rows.map((row, index) => [row, index]));
        this.sortKey = null;
        this.sortDirection = 1;

        this.populateFilter(this.positionSelect, 2, 'Všetky pozície');
        this.populateFilter(this.teamSelect, 4, 'Všetky tímy');
        this.bindEvents();
        this.update();
    }

    normalize(value) {
        return value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('sk').trim();
    }

    populateFilter(select, cellIndex, defaultLabel) {
        const values = new Set(this.rows.map(row => row.cells[cellIndex].textContent.trim()));
        Array.from(values).sort((a, b) => a.localeCompare(b, 'sk')).forEach(value => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = value;
            select.append(option);
        });
        select.options[0].textContent = defaultLabel;
    }

    bindEvents() {
        this.searchInput.addEventListener('input', () => this.update());
        this.positionSelect.addEventListener('change', () => this.update());
        this.teamSelect.addEventListener('change', () => this.update());
        this.resetButton.addEventListener('click', () => this.reset());
        this.sortButtons.forEach(button => {
            button.addEventListener('click', () => this.sortBy(button.dataset.playerSort));
        });
    }

    matches(row, search, position, team) {
        const name = this.normalize(`${row.cells[0].textContent} ${row.cells[1].textContent}`);
        const rowPosition = row.cells[2].textContent.trim();
        const rowTeam = row.cells[4].textContent.trim();
        return name.includes(search)
            && (!position || rowPosition === position)
            && (!team || rowTeam === team);
    }

    update() {
        const search = this.normalize(this.searchInput.value);
        const position = this.positionSelect.value;
        const team = this.teamSelect.value;
        let visibleCount = 0;

        this.rows.forEach(row => {
            const visible = this.matches(row, search, position, team);
            row.hidden = !visible;
            if (visible) visibleCount++;
        });

        this.emptyRow.hidden = visibleCount > 0;
        this.countElement.textContent = `Zobrazených ${visibleCount} z ${this.rows.length} hráčov.`;
    }

    sortBy(key) {
        this.sortDirection = this.sortKey === key ? -this.sortDirection : 1;
        this.sortKey = key;
        const columnIndex = {
            name: 0,
            surname: 1,
            position: 2,
            'shirt-number': 3,
            team: 4
        }[key];

        this.rows.sort((first, second) => {
            const firstValue = first.cells[columnIndex].textContent.trim();
            const secondValue = second.cells[columnIndex].textContent.trim();
            const comparison = key === 'shirt-number'
                ? Number(firstValue) - Number(secondValue)
                : firstValue.localeCompare(secondValue, 'sk', { sensitivity: 'base' });
            return comparison * this.sortDirection;
        });

        this.rows.forEach(row => this.body.append(row));
        this.updateSortIndicators();
    }

    updateSortIndicators() {
        this.sortButtons.forEach(button => {
            const active = button.dataset.playerSort === this.sortKey;
            const heading = button.closest('[data-sort-column]');
            const indicator = button.querySelector('span');
            heading.setAttribute('aria-sort', active
                ? (this.sortDirection === 1 ? 'ascending' : 'descending')
                : 'none');
            indicator.textContent = active
                ? (this.sortDirection === 1 ? '↑' : '↓')
                : '↕';
        });
    }

    reset() {
        this.searchInput.value = '';
        this.positionSelect.value = '';
        this.teamSelect.value = '';
        this.sortKey = null;
        this.sortDirection = 1;
        this.rows.sort((first, second) => this.defaultOrder.get(first) - this.defaultOrder.get(second));
        this.rows.forEach(row => this.body.append(row));
        this.updateSortIndicators();
        this.update();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const table = document.querySelector('[data-player-table]');
    const controls = document.querySelector('[data-player-controls]');
    const countElement = document.querySelector('[data-player-count]');
    if (table && controls && countElement) {
        new PlayerTable(table, controls, countElement);
    }
});
