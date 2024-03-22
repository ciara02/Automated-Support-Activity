$(document).ready(function () {
    $('#activity-accept-table').DataTable({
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
    });
});

// // Get Engineer
// $(document).ready(function () {
//     $('#engineername').select2({
//         width: '100%',
//         multiple: true,
//         tags: true,
//         ajax: {
//             url: '/ldap',
//             dataType: 'json',
//             delay: 250, // Delay in milliseconds before making the request
//             data: function (params) {
//                 return {
//                     term: params.term, // Pass the search term to the server
//                 };
//             },
//             processResults: function (data) {
//                 return {
//                     results: $.map(data.data, function (item) {
//                         return {
//                             id: item,
//                             text: item
//                         };
//                     })
//                 };
//             }
//         }
//     });
// });

$(document).ready(function () {
    $('#engineername').select2({
        width: '100%',
        multiple: true,
        tags: true,
        ajax: {
            url: '/ldap',
            dataType: 'json',
            delay: 50,
            data: function (params) {
                return {
                    search: params.term // Search term
                };
            },
            processResults: function (data) {
                return {
                    results: $.map(data, function (item) { // Adjust based on the actual response format
                        return {
                            id: item.engineer, // Use the engineer's name as the id
                            text: item.engineer // And display text
                        };
                    }).sort(function(a, b) {
                        // Compare the engineer names (text) to sort them alphabetically
                        return a.text.localeCompare(b.text);
                    })
                };
            }
        }
    });
});


// /////////////////////// -- Clickable Datatable -- //////////////////////


$(document).ready(function () {
    // $('#project-table').DataTable();

    $('#activity-accept-table tbody').on('click', 'tr', function () {
        // Get the column data
        var ActivityDate = $(this).find('td:eq(0)').text();
        var engr = $(this).find('td:eq(1)').text();
        var Ref_No = $(this).find('td:eq(2)').text();
        var activ_details = $(this).find('td:eq(3)').text();
        var Reseller = $(this).find('td:eq(4)').text();
        var End_User = $(this).find('td:eq(5)').text();
        var Created_By = $(this).find('td:eq(10)').text();
        var proj_list = $(this).find('td:eq(11)').text();
        var Reseller_Contact = $(this).find('td:eq(12)').text();
        var EndUser_Contact = $(this).find('td:eq(13)').text();
        var Date_Created = $(this).find('td:eq(14)').text().trim();
        var act_Done = $(this).find('td:eq(15)').text();

        // Populate the modal with the captured project code and name
        $('#activity_date').val(ActivityDate);
        $('#engineer').val(engr);
        $('#refno').val(Ref_No);
        $('#activity_details').val(activ_details);
        $('#reseller').val(Reseller);
        $('#end_user').val(End_User);
        $('#created_by').val(Created_By);
        $('#Proj_Name').val(proj_list);
        $('#reseller_contact').val(Reseller_Contact);
        $('#EU_Contact').val(EndUser_Contact);
        $('#date').val(Date_Created);
        $('#Act_Done').val(act_Done);

        // Activate the modal
        $('#edit_datatable_row').modal('show');
    });
});



$(document).ready(function () {

    $('#activity-accept-table tbody').on('click', 'tr', function () {

        var Ref_No = $(this).find('td:eq(2)').text();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: '/tab-activity/getRefNumber',
            method: 'POST',
            data: {
                refNumber: Ref_No
            },
            success: function (response) {

                // Checking if response contains expected data
                if (response.activity_acceptance && response.activity_acceptance.approver) {
                    // Get the approver 
                    let companyName = response.activity_acceptance.approver.aaa_company;
                    let approverName = response.activity_acceptance.approver.aaa_name;
                    let positionName = response.activity_acceptance.approver.aaa_position;
                    let emailName = response.activity_acceptance.approver.aaa_email;
                    
                    $('#company_name').val(companyName);
                    $('#approver_name').val(approverName);
                    $('#position').val(positionName);
                    $('#email_add').val(emailName);
                }

            },
            error: function (xhr, status, error) {
                console.error('Error:', xhr.responseText);
            }
        });
    });
});





