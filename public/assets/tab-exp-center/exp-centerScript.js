$(document).ready(function () {
    $('#expCenterTable').DataTable({
        dom: 'Bfrtip',
        buttons: [{
            text: '<i class="bi bi-download"></i> Excel',
            extend: 'excel',
            className: 'btn btn-secondary custom-excel',
            filename: function () {
                var currentDate = new Date();
                var formattedDate = currentDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                return 'ASA_Experience-Center_Report_' + formattedDate;
            }
        }],
       responsive: true,
       deferRender: true,
       scrollX: true,
       scrollCollapse: true,
       fixedColumns: true,

   });
});

$(document).ready(function() {
    $('#expCenterTable').DataTable();
    
    $('#expCenterTable tbody').on('click', 'tr', function() {
        $('#experienceModal').modal('show');
        
        var data = $(this).data('refno').split('|');
        console.log('Data extracted:', data); // Verify the data extracted
        var refNo = data[0];
    
        $('#refNo').text('Reference No: ' + refNo);
    });
});