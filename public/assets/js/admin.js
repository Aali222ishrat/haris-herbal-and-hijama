// Haris Herbal - Admin JS
document.addEventListener('DOMContentLoaded', () => {
  // sidebar toggle (mobile)
  const burger = document.getElementById('adBurger');
  const sidebar = document.getElementById('adSidebar');
  if (burger && sidebar) burger.addEventListener('click', () => sidebar.classList.toggle('open'));

  // Revenue chart
  const rc = document.getElementById('revenueChart');
  if (rc && window.Chart) {
    new Chart(rc, {
      type: 'line',
      data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
       datasets: [

{
    label: 'Ecommerce Revenue',
    data: window.dashboardData.monthlyRevenue,
    borderColor: '#1f6b46',
    backgroundColor: 'transparent',
    tension: 0.4,
    borderWidth: 3,
    pointRadius: 4
},

{
    label: 'Clinic Revenue',
    data: window.dashboardData.monthlyClinicRevenue,
    borderColor: '#2563eb',
    backgroundColor: 'transparent',
    tension: 0.4,
    borderWidth: 3,
    pointRadius: 4
},

{
    label: 'Total Revenue',
    data: window.dashboardData.monthlyTotalRevenue,
    borderColor: '#c9a44c',
    backgroundColor: 'transparent',
    tension: 0.4,
    borderWidth: 3,
    pointRadius: 4
}

]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: true, position:'top' } },
        scales: { y: { grid: { color: '#eef2ee' } }, x: { grid: { display: false } } }
      }
    });
  }

  // Orders chart
  const oc = document.getElementById('ordersChart');
  if (oc && window.Chart) {
    new Chart(oc, {
      type: 'bar',
      data: {
        labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
        datasets: [{
          label: 'Orders', data: [24, 32, 28, 41, 36, 52, 46],
          backgroundColor: '#1f6b46', borderRadius: 8, barThickness: 22
        }]
      },
      options: { responsive: true, maintainAspectRatio: false, plugins:{legend:{display:false}},
        scales: { y:{grid:{color:'#eef2ee'}}, x:{grid:{display:false}} } }
    });
  }

  // Category donut
  const cc = document.getElementById('categoryChart');
  if (cc && window.Chart) {
    new Chart(cc, {
      type: 'doughnut',
      data: {
        labels: ['Ecommerce', 'Clinic'],
        datasets: [{
          data: window.dashboardData.revenueDistribution,
          backgroundColor: ['#2e8b57','#a8862f', '#1f6b46','#c9a44c','#a8862f'],
          borderWidth: 0
        }]
      },
      options: { responsive: true, maintainAspectRatio: false, cutout: '68%',
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 14 } } } }
    });
  }
});
