$(document).ready(function() {
  const dataTable = $('#cash-request-table').DataTable();

  // Open project reference links in new tab
  document.querySelectorAll('.proj_ref_link').forEach(function (link) {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      window.open(this.href, '_blank');
    });
  });

  const showLoading = () => document.getElementById('loadingOverlay').style.display = 'block';
  const hideLoading = () => document.getElementById('loadingOverlay').style.display = 'none';

  document.querySelectorAll('#cash-request-table tbody tr').forEach(row => {
    row.addEventListener('click', function () {
      const cells = this.getElementsByTagName('td');
      const projRefId = cells[5]?.innerText.trim();
      const modalBody = document.getElementById('modalHistoryBody');
      const loadingView = document.getElementById('modalLoading');

      showLoading();
      loadingView.style.display = 'none';

      fetch(`/cash-requests/${projRefId}/histories`)
        .then(response => {
          if (!response.ok) throw new Error('Failed to fetch histories');
          return response.json();
        })
        .then(histories => {
          hideLoading();
          modalBody.innerHTML = '';
          if (histories.length === 0) {
            modalBody.innerHTML = '<tr><td colspan="4">No history found.</td></tr>';
          } else {
            histories.forEach(history => {
              const tr = document.createElement('tr');
              tr.innerHTML = `
                <td>${history.action}</td>
                <td>${history.performed_by || ''}</td>
                <td>${history.performed_at_formatted || ''}</td>
                <td>${history.comments || ''}</td>
              `;
              modalBody.appendChild(tr);
            });
          }

          const modalEl = document.getElementById('cashRequestModal');
          if (modalEl) {
            const modal = new bootstrap.Modal(modalEl);
            modal.show();
          }
        })
        .catch(error => {
          console.error('Error fetching histories:', error);
          hideLoading();
          modalBody.innerHTML = '<tr><td colspan="4">Error loading histories.</td></tr>';
        });
    });
  });

  // Filter using DataTables API
  document.getElementById('status').addEventListener('change', function () {
    const selectedStatus = this.value;
    if (selectedStatus === 'All') {
      dataTable.column(4).search('').draw();
    } else {
      dataTable.column(4).search('^' + selectedStatus + '$', true, false).draw();
    }
  });
});

document.querySelectorAll('.proj_ref_link').forEach(link => {
  link.addEventListener('click', function (e) {
    e.stopPropagation(); 
  });
});