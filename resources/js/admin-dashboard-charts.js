function initBarChart(container) {
    const cols = Array.from(container.querySelectorAll('[data-bar-col]'));
    const tooltip = container.querySelector('[data-bar-tooltip]');
    const tooltipTitle = container.querySelector('[data-bar-tooltip-title]');
    const tooltipValue = container.querySelector('[data-bar-tooltip-value]');

    if (cols.length === 0) {
        return;
    }

    const defaultIndex = cols.length - 1;

    function setActive(index) {
        cols.forEach((col, i) => {
            const active = i === index;
            const bar = col.querySelector('[data-bar-fill]');
            const label = col.querySelector('[data-bar-label]');

            if (bar) {
                bar.classList.toggle('bg-primary', active);
                bar.classList.toggle('bg-black/15', !active);
            }

            if (label) {
                label.classList.toggle('bg-ink', active);
                label.classList.toggle('text-surface', active);
                label.classList.toggle('font-semibold', active);
                label.classList.toggle('text-muted', !active);
            }
        });

        const activeCol = cols[index];
        if (!activeCol || !tooltip) {
            return;
        }

        if (tooltipTitle) {
            tooltipTitle.textContent = activeCol.dataset.fullLabel || '';
        }

        if (tooltipValue) {
            tooltipValue.textContent = `${activeCol.dataset.count || '0'} Laporan`;
        }

        const pct = ((index + 0.5) / cols.length) * 100;
        tooltip.style.left = `clamp(4.5rem, ${pct}%, calc(100% - 4.5rem))`;
        tooltip.classList.remove('opacity-0');
    }

    cols.forEach((col, index) => {
        col.addEventListener('mouseenter', () => setActive(index));
        col.addEventListener('focus', () => setActive(index));
    });

    container.addEventListener('mouseleave', () => setActive(defaultIndex));

    setActive(defaultIndex);
}

function initLineChart(container) {
    const hits = Array.from(container.querySelectorAll('[data-line-hit]'));
    const labels = Array.from(container.querySelectorAll('[data-line-label]'));
    const guide = container.querySelector('[data-line-guide]');
    const dotLost = container.querySelector('[data-line-dot-lost]');
    const dotFound = container.querySelector('[data-line-dot-found]');
    const tooltip = container.querySelector('[data-line-tooltip]');
    const tooltipTitle = container.querySelector('[data-line-tooltip-title]');
    const tooltipLost = container.querySelector('[data-line-tooltip-lost]');
    const tooltipFound = container.querySelector('[data-line-tooltip-found]');

    if (hits.length === 0) {
        return;
    }

    const defaultIndex = hits.length - 1;

    function setActive(index) {
        const hit = hits[index];
        if (!hit) {
            return;
        }

        const x = hit.dataset.x || '0';
        const yLost = hit.dataset.yLost || '0';
        const yFound = hit.dataset.yFound || '0';

        if (guide) {
            guide.setAttribute('x1', x);
            guide.setAttribute('x2', x);
        }

        if (dotLost) {
            dotLost.setAttribute('cx', x);
            dotLost.setAttribute('cy', yLost);
        }

        if (dotFound) {
            dotFound.setAttribute('cx', x);
            dotFound.setAttribute('cy', yFound);
        }

        labels.forEach((label, i) => {
            const active = i === index;
            label.classList.toggle('bg-ink', active);
            label.classList.toggle('text-surface', active);
            label.classList.toggle('font-semibold', active);
            label.classList.toggle('text-muted', !active);
        });

        if (tooltip) {
            if (tooltipTitle) {
                tooltipTitle.textContent = hit.dataset.fullLabel || '';
            }
            if (tooltipLost) {
                tooltipLost.textContent = hit.dataset.lost || '0';
            }
            if (tooltipFound) {
                tooltipFound.textContent = hit.dataset.found || '0';
            }

            const pct = ((index + 0.5) / hits.length) * 100;
            tooltip.style.left = `clamp(5.5rem, ${pct}%, calc(100% - 5.5rem))`;
            tooltip.classList.remove('opacity-0');
        }
    }

    hits.forEach((hit, index) => {
        hit.addEventListener('mouseenter', () => setActive(index));
        hit.addEventListener('focus', () => setActive(index));
    });

    container.addEventListener('mouseleave', () => setActive(defaultIndex));

    setActive(defaultIndex);
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-bar-chart]').forEach(initBarChart);
    document.querySelectorAll('[data-line-chart]').forEach(initLineChart);
});
