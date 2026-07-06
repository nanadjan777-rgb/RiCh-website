document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-cover-preview]').forEach((input) => {
    input.addEventListener('change', () => {
      const target = document.querySelector(input.dataset.coverPreview);
      const file = input.files && input.files[0];
      if (!target || !file) return;
      target.src = URL.createObjectURL(file);
      target.classList.remove('d-none');
    });
  });

  const chartEl = document.getElementById('downloadsChart');
  if (chartEl && window.Chart) {
    new Chart(chartEl, {
      type: 'line',
      data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
          label: 'Downloads',
          data: JSON.parse(chartEl.dataset.values || '[12,19,14,25,21,34,42]'),
          borderColor: '#f1c96b',
          backgroundColor: 'rgba(214, 163, 59, .18)',
          fill: true,
          tension: .35
        }]
      },
      options: {
        plugins: { legend: { labels: { color: '#f7f1e7' } } },
        scales: {
          x: { ticks: { color: '#b9ad9b' }, grid: { color: 'rgba(255,255,255,.07)' } },
          y: { ticks: { color: '#b9ad9b' }, grid: { color: 'rgba(255,255,255,.07)' } }
        }
      }
    });
  }

  document.querySelectorAll('[data-confirm]').forEach((button) => {
    button.addEventListener('click', (event) => {
      if (!confirm(button.dataset.confirm || 'Are you sure?')) event.preventDefault();
    });
  });
});

