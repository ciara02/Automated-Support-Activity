 const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

document.addEventListener('DOMContentLoaded', function () {
    const statusEl = document.getElementById('statusText');
    const status = statusEl.textContent.trim();

    console.log("Status Text:", status);

    if (status === 'For Approval') {
        statusEl.classList.add('alert-warning');
    } else if (status === 'Disapproved') {
        statusEl.classList.add('alert-danger');
    } else if (status === 'Approved') {
        statusEl.classList.add('alert-success');
    }  else if (status === 'Rejected') {
        statusEl.classList.add('alert-danger');
    } else if (status === 'Cancelled') {
        statusEl.classList.add('alert-danger');
    } else {
        statusEl.classList.add('alert-secondary');
    }
});

  function handleAction(url, confirmText, successMessage) {
        Swal.fire({
            title: 'Confirm',
            text: confirmText,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, proceed',
            customClass: {
                popup: 'swal2-small-popup',
                title: 'swal2-small-title',
                content: 'swal2-small-content',
                confirmButton: 'swal2-small-confirm-button',
                cancelButton: 'swal2-small-cancel-button',
            }
        }).then((result) => {
            if (result.isConfirmed) {
                sessionStorage.setItem('successMessage', successMessage);
                setTimeout(() => {
                    window.location.href = url;
                }, 100); 
            }
        });
    }

     function openRejectModal() {
        document.getElementById('rejectModal').style.display = 'flex';
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').style.display = 'none';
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