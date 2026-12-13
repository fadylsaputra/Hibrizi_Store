(() => {
    'use strict';

    const report = window.SALES_REPORT;
    const isProfit = window.SALES_REPORT_VIEW === 'keuntungan';
    const canvas = document.getElementById('salesChart');
    const caption = document.getElementById('chartCaption');

    if (!report || !canvas) return;

    if (typeof Chart === 'undefined') {
        canvas.parentElement.innerHTML =
            '<p class="rpt-empty">Grafik tidak dapat dimuat. Periksa koneksi internet Anda lalu muat ulang halaman.</p>';
        return;
    }

    const COLORS = { iPhone: '#2458b8', Android: '#16a34a', Lainnya: '#94a3b8',
                     Pendapatan: '#2458b8', Modal: '#f59e0b', Laba: '#16a34a' };
    const PALETTE = ['#2458b8', '#16a34a', '#f59e0b', '#8b5cf6', '#ef4444', '#06b6d4', '#94a3b8'];

    const state = { mode: 'bar', metric: 'revenue' };
    let chart = null;

    const rupiah = (n) => (n < 0 ? '-' : '') + 'Rp ' + Math.round(Math.abs(n)).toLocaleString('id-ID');
    const compactRupiah = (n) => {
        const a = Math.abs(n), sign = n < 0 ? '-' : '';
        if (a >= 1e9) return sign + 'Rp ' + (a / 1e9).toFixed(1).replace('.', ',') + ' M';
        if (a >= 1e6) return sign + 'Rp ' + (a / 1e6).toFixed(1).replace('.', ',') + ' jt';
        if (a >= 1e3) return sign + 'Rp ' + (a / 1e3).toFixed(0) + ' rb';
        return sign + 'Rp ' + a;
    };
    const asMoney = () => isProfit || state.metric === 'revenue';
    const format = (n) => (asMoney() ? rupiah(n) : n.toLocaleString('id-ID') + ' unit');
    const colorOf = (name, i) => COLORS[name] || PALETTE[i % PALETTE.length];

    // Donat: komposisi per produk (6 teratas, sisanya digabung jadi "Lainnya").
    function doughnutData() {
        const key = isProfit ? 'profit' : (state.metric === 'revenue' ? 'revenue' : 'units');
        const items = report.products.filter((p) => !isProfit || (p.units - p.unknown > 0 && p.profit > 0));
        const sorted = items.slice().sort((a, b) => b[key] - a[key]);
        const top = sorted.slice(0, 6);
        const rest = sorted.slice(6).reduce((sum, p) => sum + p[key], 0);
        const labels = top.map((p) => p.name);
        const data = top.map((p) => p[key]);
        if (rest > 0) {
            labels.push('Lainnya');
            data.push(rest);
        }
        return { labels, data };
    }

    function buildConfig() {
        if (state.mode === 'doughnut') {
            const d = doughnutData();
            return {
                type: 'doughnut',
                data: {
                    labels: d.labels,
                    datasets: [{
                        data: d.data,
                        backgroundColor: d.labels.map((_, i) => PALETTE[i % PALETTE.length]),
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '58%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, padding: 14 } },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const pct = total ? ((ctx.parsed / total) * 100).toFixed(1) : 0;
                                    return ' ' + ctx.label + ': ' + format(ctx.parsed) + ' (' + pct + '%)';
                                }
                            }
                        }
                    }
                }
            };
        }

        const series = isProfit ? report.profitSeries : report.metrics[state.metric];
        // Balok bertumpuk hanya untuk penjualan per kategori; keuntungan dibuat berdampingan.
        const stacked = !isProfit && state.mode === 'bar' && series.length > 1;
        const isLine = state.mode === 'line';

        return {
            type: state.mode,
            data: {
                labels: report.labels,
                datasets: series.map((s, i) => {
                    const color = colorOf(s.name, i);
                    return {
                        label: s.name,
                        data: s.data,
                        backgroundColor: isLine ? color + '22' : color,
                        borderColor: color,
                        borderWidth: isLine ? 2.5 : 0,
                        borderRadius: isLine ? 0 : 5,
                        tension: 0.3,
                        fill: isLine && series.length === 1,
                        pointRadius: report.labels.length > 40 ? 2 : 3.5,
                        pointBackgroundColor: color,
                        maxBarThickness: 46
                    };
                })
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: series.length > 1, position: 'bottom', labels: { boxWidth: 12, padding: 14 } },
                    tooltip: {
                        callbacks: { label: (ctx) => ' ' + ctx.dataset.label + ': ' + format(ctx.parsed.y) }
                    }
                },
                scales: {
                    x: { stacked, grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 16 } },
                    y: {
                        stacked,
                        beginAtZero: true,
                        ticks: { precision: 0, callback: (v) => (asMoney() ? compactRupiah(v) : v) }
                    }
                }
            }
        };
    }

    function updateCaption() {
        if (!caption) return;
        const what = isProfit ? 'pendapatan, modal, dan laba'
            : (state.metric === 'revenue' ? 'pendapatan' : 'jumlah unit terjual');
        const text = {
            bar: 'Grafik balok: ' + what + ' per periode.',
            line: 'Grafik garis: tren ' + what + '.',
            doughnut: isProfit ? 'Grafik donat: porsi laba per produk (produk dengan laba positif).'
                               : 'Grafik donat: porsi ' + what + ' per produk.'
        };
        caption.textContent = text[state.mode]
            + (isProfit ? ' Hanya penjualan yang memiliki harga modal.' : '');
    }

    function render() {
        if (chart) chart.destroy();
        chart = new Chart(canvas, buildConfig());
        updateCaption();
    }

    function bindGroup(id, attr, key) {
        const group = document.getElementById(id);
        if (!group) return;
        group.addEventListener('click', (event) => {
            const button = event.target.closest('button[' + attr + ']');
            if (!button) return;
            state[key] = button.getAttribute(attr);
            group.querySelectorAll('button').forEach((b) => b.classList.toggle('active', b === button));
            render();
        });
    }

    bindGroup('chartModes', 'data-mode', 'mode');
    bindGroup('chartMetrics', 'data-metric', 'metric');
    render();
})();
