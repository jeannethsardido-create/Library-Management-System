const toggle = document.getElementById('darkModeToggle');
if (toggle) {
    toggle.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('csucc-dark-mode', document.body.classList.contains('dark-mode') ? '1' : '0');
    });
}

if (localStorage.getItem('csucc-dark-mode') === '1') {
    document.body.classList.add('dark-mode');
}

const monthlyChart = document.getElementById('monthlyChart');
if (monthlyChart && window.Chart) {
    const labels = JSON.parse(monthlyChart.dataset.labels || '[]').reverse();
    const values = JSON.parse(monthlyChart.dataset.values || '[]').reverse();
    new Chart(monthlyChart, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Borrowed books',
                data: values,
                backgroundColor: '#006633',
                borderColor: '#d6a329',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
}
