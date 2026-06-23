

document.addEventListener('DOMContentLoaded', () => {

  
  const sidebar  = document.querySelector('.admin-sidebar');
  const overlay  = document.querySelector('.sidebar-overlay');
  const toggleBtn = document.querySelector('.sidebar-toggle');

  function openSidebar() {
    sidebar?.classList.add('open');
    overlay?.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    sidebar?.classList.remove('open');
    overlay?.classList.remove('active');
    document.body.style.overflow = '';
  }

  toggleBtn?.addEventListener('click', () =>
    sidebar?.classList.contains('open') ? closeSidebar() : openSidebar()
  );
  overlay?.addEventListener('click', closeSidebar);

  const clock = document.getElementById('liveClock');
  if (clock) {
    const tick = () => {
      const now = new Date();
      clock.textContent = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    };
    tick();
    setInterval(tick, 1000);
  }


  const currentPath = window.location.pathname;
  document.querySelectorAll('.nav-link').forEach(link => {
    if (link.getAttribute('href') === currentPath) link.classList.add('active');
  });

  const revenueCtx = document.getElementById('revenueChart');
  if (revenueCtx && window.Chart) {
    const gradient = revenueCtx.getContext('2d').createLinearGradient(0, 0, 0, 280);
    gradient.addColorStop(0,   'rgba(201,168,76,0.25)');
    gradient.addColorStop(1,   'rgba(201,168,76,0)');

    new Chart(revenueCtx, {
      type: 'line',
      data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [
          {
            label: 'Revenue',
            data: [42000,51000,47000,62000,58000,73000,68000,85000,79000,91000,88000,104000],
            borderColor: '#c9a84c',
            backgroundColor: gradient,
            borderWidth: 2.5,
            pointBackgroundColor: '#c9a84c',
            pointBorderColor: '#0b0f1a',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0.4,
            fill: true,
          },
          {
            label: 'Orders',
            data: [820,940,880,1120,1050,1380,1240,1580,1460,1720,1650,1940],
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.08)',
            borderWidth: 2,
            pointBackgroundColor: '#3b82f6',
            pointBorderColor: '#0b0f1a',
            pointBorderWidth: 2,
            pointRadius: 3,
            pointHoverRadius: 5,
            tension: 0.4,
            fill: true,
            yAxisID: 'y1',
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#161d2e',
            borderColor: 'rgba(201,168,76,0.3)',
            borderWidth: 1,
            titleColor: '#eef0f6',
            bodyColor: '#8b93a7',
            padding: 12,
            callbacks: {
              label: (ctx) => ctx.datasetIndex === 0
                ? ` Revenue: $${ctx.parsed.y.toLocaleString()}`
                : ` Orders: ${ctx.parsed.y.toLocaleString()}`,
            },
          },
        },
        scales: {
          x: {
            grid: { color: 'rgba(255,255,255,0.04)' },
            ticks: { color: '#4e5872', font: { size: 12 } },
          },
          y: {
            grid: { color: 'rgba(255,255,255,0.04)' },
            ticks: { color: '#4e5872', font: { size: 12 }, callback: v => '$' + (v/1000).toFixed(0) + 'k' },
          },
          y1: {
            position: 'right',
            grid: { display: false },
            ticks: { color: '#4e5872', font: { size: 12 } },
          },
        },
      },
    });
  }


  const donutCtx = document.getElementById('categoryDonut');
  if (donutCtx && window.Chart) {
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Electronics','Clothing','Accessories','Home & Living','Sports'],
        datasets: [{
          data: [38, 24, 16, 14, 8],
          backgroundColor: ['#c9a84c','#3b82f6','#22c55e','#f59e0b','#8b5cf6'],
          borderColor: '#161d2e',
          borderWidth: 3,
          hoverOffset: 6,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#161d2e',
            borderColor: 'rgba(201,168,76,0.3)',
            borderWidth: 1,
            titleColor: '#eef0f6',
            bodyColor: '#8b93a7',
            padding: 12,
            callbacks: { label: (ctx) => ` ${ctx.label}: ${ctx.parsed}%` },
          },
        },
      },
    });
  }


  window.adminConfirmDelete = function(formId, itemName = 'this item') {
    if (!window.Swal) { document.getElementById(formId)?.submit(); return; }
    Swal.fire({
      title: 'Delete ' + itemName + '?',
      text: 'This action cannot be undone.',
      icon: 'warning',
      background: '#161d2e',
      color: '#eef0f6',
      iconColor: '#ef4444',
      showCancelButton: true,
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#1a2236',
      confirmButtonText: 'Yes, delete it',
      cancelButtonText: 'Cancel',
      customClass: {
        popup: 'swal-admin-popup',
        confirmButton: 'swal-confirm-btn',
        cancelButton: 'swal-cancel-btn',
      },
    }).then(result => {
      if (result.isConfirmed) document.getElementById(formId)?.submit();
    });
  };

  window.adminConfirmAction = function(formId, title, text, btnText = 'Confirm') {
    if (!window.Swal) { document.getElementById(formId)?.submit(); return; }
    Swal.fire({
      title, text, icon: 'question',
      background: '#161d2e', color: '#eef0f6', iconColor: '#c9a84c',
      showCancelButton: true,
      confirmButtonColor: '#c9a84c',
      cancelButtonColor: '#1a2236',
      confirmButtonText: btnText,
      cancelButtonText: 'Cancel',
    }).then(result => {
      if (result.isConfirmed) document.getElementById(formId)?.submit();
    });
  };

  
  window.adminToast = function(type, message) {
    if (!window.Swal) return;
    const iconColors = { success:'#22c55e', error:'#ef4444', warning:'#f59e0b', info:'#3b82f6' };
    Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3500,
      timerProgressBar: true,
      background: '#161d2e',
      color: '#eef0f6',
      iconColor: iconColors[type] || '#c9a84c',
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
      },
    }).fire({ icon: type, title: message });
  };

  const body = document.body;
  if (body.dataset.toastSuccess) adminToast('success', body.dataset.toastSuccess);
  if (body.dataset.toastError)   adminToast('error',   body.dataset.toastError);
  if (body.dataset.toastWarning) adminToast('warning', body.dataset.toastWarning);

});