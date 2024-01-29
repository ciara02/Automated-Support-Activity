// IMPLEMENTATION's DATATABLE
$(document).ready(function () {
    var table = $('#implementation-datatable').DataTable({
        dom: 'Bfrtip',
        buttons: [{
                text: '<span>Excel</span>',
                extend: 'excel',
                className: 'btn btn-success'
            },

        ],
        responsive: true,
        deferRender: true,
        scrollX: true,
        scrollCollapse: true,
        fixedColumns: true
    });
});