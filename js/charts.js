// ============================================
// CHARTS.JS - DATA VISUALIZATION
// ============================================

// Wait for DOM to load
document.addEventListener('DOMContentLoaded', function() {
    
    // Chart 1: Income Inequality Bar Chart
    const ctx1 = document.getElementById('incomeInequalityChart');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: ['New York', 'Los Angeles', 'Chicago', 'London', 'Tokyo'],
                datasets: [
                    {
                        label: 'Top 10% Income Share (%)',
                        data: [52, 48, 45, 54, 41],
                        backgroundColor: '#d4af37',
                        borderColor: '#b4942f',
                        borderWidth: 1
                    },
                    {
                        label: 'Bottom 50% Income Share (%)',
                        data: [12, 14, 15, 11, 18],
                        backgroundColor: '#333333',
                        borderColor: '#555555',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: '#e0e0e0' }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Percentage (%)', color: '#e0e0e0' },
                        ticks: { color: '#e0e0e0' }
                    },
                    x: {
                        ticks: { color: '#e0e0e0' }
                    }
                }
            }
        });
    }
    
    // Chart 2: Gini Coefficient Trend Line Chart
    const ctx2 = document.getElementById('giniTrendChart');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ['2010', '2012', '2014', '2016', '2018', '2020', '2022', '2024'],
                datasets: [
                    {
                        label: 'Global Urban Gini Index',
                        data: [0.46, 0.47, 0.48, 0.49, 0.50, 0.51, 0.52, 0.53],
                        borderColor: '#d4af37',
                        backgroundColor: 'rgba(212, 175, 55, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: '#d4af37',
                        pointBorderColor: '#000'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: '#e0e0e0' }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 0.4,
                        max: 0.6,
                        title: { display: true, text: 'Gini Coefficient', color: '#e0e0e0' },
                        ticks: { color: '#e0e0e0' }
                    },
                    x: {
                        ticks: { color: '#e0e0e0' }
                    }
                }
            }
        });
    }
});