// Define dataTable outside $(document).ready() so it's accessible globally
var dataTable;

$(document).ready(function () {
    // Initialize DataTable
    dataTable = $('#datatable1').DataTable({
        dom: 'Bfrtip',
        buttons: [{
            text: '<span>Excel</span>',
            extend: 'excel',
            className: 'link-excel btn btn-success'
        }],
        responsive: true,
        deferRender: true,
        scrollCollapse: true,
        fixedColumns: true,
        scrollX: true,
    });

    // Delegate click event handling to parent element
    $('#datatable1').on('click', 'tbody td', function () {
        // Remove previous highlight class
        $(this).closest('table').find('tr.highlight').removeClass('highlight');

        // Add highlight to the parent tr of the clicked td
        $(this).closest('tr').addClass("highlight");
    });

    $('#searchMethod').submit(function (e) {
        e.preventDefault();
 
        // Show loading animation
        $('#loading').show();

        var formData = $(this).serialize();

        $.ajax({
            url: $(this).attr('action'),
            method: $(this).attr('method'),
            data: formData,
            dataType: 'json',
            success: function (response) {
                // Hide loading animation when request is complete
                $('#loading').hide();
                
                console.log(response);

                if (response.status === 'success') {
                    // Clear existing table rows
                    dataTable.clear();

                    // Populate table with received data
                    $.each(response.data, function (index, item) {
                        dataTable.row.add([
                            item.ar_activityDate,
                            item.ar_refNo,
                            item.act_reportEngr ? item.act_reportEngr.engr_name : '',
                            item.timeFrom ? item.timeFrom.key_time : '',
                            item.timeTo ? item.timeTo.key_time : '',
                            item.category ? item.category.report_name : '',
                            item.activitytype ? item.activitytype.type_name : '',
                            item.prod_line ? item.prod_line.ProductLine : '',
                            item.ar_activity,
                            item.ar_resellers,
                            item.ar_venue,
                            item.statustype ? item.statustype.status_name : ''
                        ]).draw();
                    });

                    var newHref = "/tab-activity/print"
                        + "?dateFrom=" + response.dateFrom
                        + "&dateTo=" + response.dateTo
                        + "&engineers=" + response.engineers;

                    console.log(newHref);

                    var printButton = document.querySelector('.btn-print');
                    if (newHref) {
                        printButton.setAttribute('href', newHref);
                        printButton.classList.remove('disabled');
                    } else {
                        printButton.setAttribute('href', '');
                        printButton.classList.add('disabled');
                    }

                } else if (response.status === 'info') {
                    window.alert(response.message);
                } else if (response.status === 'error') {
                    window.alert(response.message);
                }
            },
            error: function (xhr, message, error) {
                // Hide loading animation on error
                $('#loading').hide();
                console.error('Error:', error);
            }
        });
    });
});
