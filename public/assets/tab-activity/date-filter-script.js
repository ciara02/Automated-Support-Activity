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
                        // Create a new row element
                        var $row = $('<tr>');
                        
                        // Append each cell to the row
                        $row.append(`<td>${item.ar_activityDate}</td>`);
                        $row.append(`<td>${item.ar_refNo}</td>`);
                        $row.append(`<td>${item.act_reportEngr ? item.act_reportEngr.engr_name : ''}</td>`);
                        $row.append(`<td>${item.timeFrom ? item.timeFrom.key_time : ''}</td>`);
                        $row.append(`<td>${item.timeTo ? item.timeTo.key_time : ''}</td>`);
                        $row.append(`<td>${item.category ? item.category.report_name : ''}</td>`);
                        $row.append(`<td>${item.activitytype ? item.activitytype.type_name : ''}</td>`);
                        $row.append(`<td>${item.prod_line ? item.prod_line.ProductLine : ''}</td>`);
                        $row.append(`<td>${item.ar_activity}</td>`);
                        $row.append(`<td>${item.ar_resellers}</td>`);
                        $row.append(`<td>${item.ar_venue}</td>`);
                        $row.append(`<td>${item.statustype ? item.statustype.status_name : ''}</td>`);
                        
                        // Append the row to the table body
                        $('#datatable1 tbody').append($row);
                    });
                    
                    // Add click event handler to table cells
                    $('#datatable1 tbody td').on('click', function() {
                        // Remove previous highlight class
                        $(this).closest('table').find('tr.highlight').removeClass('highlight');
                        
                        // Add highlight to the parent tr of the clicked td
                        $(this).closest('tr').addClass("highlight");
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
