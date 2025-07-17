 const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

document.addEventListener('DOMContentLoaded', function () {
    // 1. Status color logic
    const statusEl = document.getElementById('statusText');
    const status = statusEl?.textContent.trim();
    if (statusEl) {
        console.log("Status Text:", status);
        if (status === 'For Approval') statusEl.classList.add('alert-warning');
        else if (['Disapproved', 'Rejected', 'Cancelled'].includes(status)) statusEl.classList.add('alert-danger');
        else if (status === 'Approved') statusEl.classList.add('alert-success');
        else statusEl.classList.add('alert-secondary');
    }

    // 2. Cancel button visibility
    const cancelBtn = document.getElementById('cancelBtn');
    const hash = cancelBtn?.dataset.hash;
    if (cancelBtn && hash) {
        fetch(`/cash-advance/request/status/${hash}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'Approved') {
                    cancelBtn.style.display = 'inline-block';
                } else {
                    cancelBtn.style.display = 'none';
                }
            })
            .catch(error => console.error('Failed to fetch status:', error));
    }
     const editBtn = document.getElementById('editBtn');
    const editHash = editBtn?.dataset.hash;

    if (editBtn && editHash) {
        fetch(`/cash-advance/request/status/${editHash}`)
            .then(response => response.json())
            .then(data => {
                // Show edit only if status is Rejected or Cancelled
                if (data.status === 'Rejected' || data.status === 'Cancelled') {
                    editBtn.style.display = 'inline-block';
                } else {
                    editBtn.style.display = 'none';
                }
            })
            .catch(error => console.error('Failed to fetch status:', error));
    }

    // 3. Show success message
    const message = sessionStorage.getItem('successMessage');
    if (message) {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: message,
            timer: 2000,
            showConfirmButton: false
        });
        sessionStorage.removeItem('successMessage');
    }
});


function handleApprove(url) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    Swal.fire({
        title: 'Approve Request',
        text: 'Are you sure you want to approve this?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, approve',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'swal2-small-popup',
            title: 'swal2-small-title',
            content: 'swal2-small-content',
            confirmButton: 'swal2-small-confirm-button',
            cancelButton: 'swal2-small-cancel-button',
        },
        preConfirm: () => {
            return fetch(url, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(res => res.json())
            .catch(error => {
                Swal.showValidationMessage('Failed to approve: ' + error.message);
                return false;
            });
        }
    }).then(result => {
        if (result.isConfirmed && result.value?.status === 'Approved') {
            sessionStorage.setItem('successMessage', result.value.message);
            location.reload(); // or update DOM directly if you prefer
        }
    });
}
function handleDisapprove(url) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    Swal.fire({
        title: 'Disapprove Request',
        input: 'textarea',
        inputAttributes: {
            'aria-label': 'Type your reason here',
            'style': 'height: 150px;',
        },
        inputPlaceholder: 'Enter your reason...',
        showCancelButton: true,
        confirmButtonText: 'Submit Disapproval',
        cancelButtonText: 'Cancel',
        icon: 'warning',
        customClass: {
            popup: 'swal2-small-popup',
            title: 'swal2-small-title',
            content: 'swal2-small-content',
            confirmButton: 'swal2-small-confirm-button',
            cancelButton: 'swal2-small-cancel-button',
        },
        preConfirm: (comment) => {
            if (!comment.trim()) {
                Swal.showValidationMessage('Disapproval reason is required.');
                return false;
            }

            return fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ comment }),
            })
            .then(response => response.json())
            .catch(error => {
                Swal.showValidationMessage('Failed to disapprove: ' + error.message);
                return false;
            });
        }
    }).then((result) => {
        if (result.isConfirmed && result.value?.status === 'Disapproved') {
            sessionStorage.setItem('successMessage', result.value.message);
            location.reload();
        }
    });
}

   function handleRejectWithComment(url) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    Swal.fire({
        title: 'Reject Request',
        input: 'textarea',
        inputAttributes: {
            'aria-label': 'Type your reason here',
            'style': 'height: 150px;',
        },
        inputPlaceholder: 'Enter your reason...',
        showCancelButton: true,
        confirmButtonText: 'Submit Rejection',
        cancelButtonText: 'Cancel',
        icon: 'warning',
        customClass: {
            popup: 'swal2-small-popup',
            title: 'swal2-small-title',
            content: 'swal2-small-content',
            confirmButton: 'swal2-small-confirm-button',
            cancelButton: 'swal2-small-cancel-button',
        },
        preConfirm: (comment) => {
            if (!comment.trim()) {
                Swal.showValidationMessage('Rejection reason is required.');
                return false;
            }

            return fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ comment }),
            })
            .then(response => response.json())
            .catch(error => {
                Swal.showValidationMessage('Failed to reject: ' + error.message);
                return false;
            });
        }
    }).then((result) => {
        if (result.isConfirmed && result.value?.status === 'Rejected') {
            sessionStorage.setItem('successMessage', result.value.message);
            location.reload();
        }
    });
}


document.addEventListener('DOMContentLoaded', function () {
        const message = sessionStorage.getItem('successMessage');
        if (message) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: message,
                timer: 2000,
                showConfirmButton: false,
                customClass: {
                    popup: 'swal2-small-popup',
                    title: 'swal2-small-title',
                    content: 'swal2-small-content',
                }
            });
            sessionStorage.removeItem('successMessage');
        }
});

function handleCancelWithComment(url) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    Swal.fire({
        title: 'Cancel Request',
        input: 'textarea',
        inputAttributes: {
            'aria-label': 'Type your reason here',
            'style': 'height: 150px;',
        },
        inputPlaceholder: 'Enter your reason...',
        showCancelButton: true,
        confirmButtonText: 'Submit Cancellation',
        cancelButtonText: 'Cancel',
        icon: 'warning',
        customClass: {
            popup: 'swal2-small-popup',
            title: 'swal2-small-title',
            content: 'swal2-small-content',
            confirmButton: 'swal2-small-confirm-button',
            cancelButton: 'swal2-small-cancel-button',
        },
        preConfirm: (comment) => {
            if (!comment.trim()) {
                Swal.showValidationMessage('Cancellation reason is required.');
                return false;
            }

            return fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ comment })
            })
            .then(response => response.json())
            .catch(error => {
                Swal.showValidationMessage('Failed to cancel: ' + error.message);
                return false;
            });
        }
    }).then((result) => {
        if (result.isConfirmed && result.value?.status === 'success') {
            sessionStorage.setItem('successMessage', result.value.message);
            location.reload();
        }
    });
}

  function handleEdit(url) {
        Swal.fire({
            title: 'Edit Request?',
            text: "Are you sure you want to edit this request?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#aaa',
            confirmButtonText: 'Yes, edit it',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }