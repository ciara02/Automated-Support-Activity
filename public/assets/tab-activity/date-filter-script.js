$(document).ready(function () {
    $('#searchMethod').submit(function (e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: $(this).attr('action'), 
            method: $(this).attr('method'), 
            data: formData, 
            dataType: 'json', 
            success: function (response) {
                if (response.status === 'success') {
                    // Clear existing table rows
                    $('#datatable1 tbody').empty();

                    // Populate table with received data
                    $.each(response.data, function(index, item) {
                        $('#datatable1 tbody').append(`
                            <tr>
                                <td>${item.ar_activityDate}</td>
                                <td>${item.ar_refNo}</td>
                                <td>${item.act_reportEngr ? item.act_reportEngr.engr_name : ''}</td>
                                <td>${item.timeFrom ? item.timeFrom.key_time : ''}</td>
                                <td>${item.timeTo ? item.timeTo.key_time : ''}</td>
                                <td>${item.category ? item.category.report_name : ''}</td>
                                <td>${item.activitytype ? item.activitytype.type_name : ''}</td>
                                <td>${item.prod_line ? item.prod_line.ProductLine : ''}</td>
                                <td>${item.ar_activity}</td>
                                <td>${item.ar_resellers}</td>
                                <td>${item.ar_venue}</td>
                                <td>${item.statustype ? item.statustype.status_name : ''}</td>
                            </tr>
                        `);
                    });
                } else if (response.status === 'info') {
                    window.alert(response.message);
                }else if(response.status === 'error'){
                    window.alert(response.message);
                }
            },
            error: function (xhr, message, error) {
                console.error('Error:', error);
            }
        });
    });
});
