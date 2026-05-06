import Chart from "chart.js/auto";

window.setupCashflowChart = function (chartData) {
    const canvas = document.getElementById("cashflowChart");
    if (!canvas) return;

    const existing = Chart.getChart(canvas);
    if (existing) existing.destroy();

    new Chart(canvas, {
        type: "bar",
        data: {
            labels: Object.keys(chartData),
            datasets: [
                {
                    label: "Pemasukan",
                    data: Object.values(chartData).map((d) => d.income),
                    backgroundColor: "#10b981",
                    borderRadius: 6,
                },
                {
                    label: "Pengeluaran",
                    data: Object.values(chartData).map((d) => d.expense),
                    backgroundColor: "#f43f5e",
                    borderRadius: 6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "#0f172a",
                    padding: 12,
                    callbacks: {
                        label: (c) =>
                            ` Rp ${c.parsed.y.toLocaleString("id-ID")}`,
                    },
                },
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: "#64748b" },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: "#f1f5f9" },
                    ticks: {
                        color: "#64748b",
                        callback: (v) =>
                            v >= 1e6
                                ? (v / 1e6).toFixed(1) + "jt"
                                : v.toLocaleString("id-ID"),
                    },
                },
            },
        },
    });
};
