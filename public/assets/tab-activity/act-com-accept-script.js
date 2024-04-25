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
        scrollX: true,
        scrollCollapse: true,
        fixedColumns: true,
    });
});

$(document).ready(function() {
    // Function to disable dateFrom if StartDate is empty
    function disableDateTo() {
        var startDate = $("#dateFrom").val();
        if (startDate === "") {
            $("#dateTo").prop("disabled", true);
            $("#dateTo").val("");
        } else {
            $("#dateTo").prop("disabled", false);
        }
    }
    // Call the function initially
    disableDateTo();

    // Event listener for changes in StartDate
    $("#dateFrom").change(function() {
        disableDateTo();
    });

    // Event listener for changes in EndDate
    $("#dateTo").change(function() {
        // Date Restriction
        var dateFrom = new Date($("#dateFrom").val());
        var dateTo = new Date($("#dateTo").val());

        // Check if dateFrom is greater than dateTo
        if (dateFrom > dateTo) {
           
            alert("End date cannot be earlier than start date.");
  
            $("#dateTo").val("");
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    // Attach an event listener to the Filter button
    document.getElementById('filter_button').addEventListener('click', function() {
        // Retrieve the values of startDate, endDate, and engineername
        var startDate = document.getElementById('dateFrom').value;
        var endDate = document.getElementById('dateTo').value;
        var engineerName = document.getElementById('engineername').value;

        if (startDate === '' && endDate === '' && engineerName === '') {
            alert('Please provide Start Date, End Date, or Engineer Name');
            return; // Stop further execution
        } else if (startDate !== '' && endDate === '') {
            alert('Please provide End Date');
            return; // Stop further execution
        } else if (startDate === '' && endDate !== '') {
            alert('Please provide Start Date');
            return; // Stop further execution
        }
           // Function to restore input values
        function restoreInputValues() {
        document.getElementById('dateFrom').value = startDate;
        document.getElementById('dateTo').value = endDate;
        document.getElementById('engineername').value = engineerName;
        }
            // Proceed with AJAX request if the difference is within 1 year
            // Show loading animation
            $('#loading2').show();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Send AJAX request to the controller
            $.ajax({
                url: '/tab-activity/searchActCompletionAcceptanceReport',  // update this URL as per your route
                type: 'GET',
                data:  {
                    startDate: startDate,
                    endDate: endDate,
                    engineerName: engineerName
                },
                success: function (response) {
                    console.log('Response from server:', response);
                    restoreInputValues();

                    $('#loading2').hide();

                    $('#activity-accept-table').DataTable().clear().destroy();
                    $('#activity-accept-table thead').empty();

                    columns = [
                        { title: "Date", data: "ar_activityDate" },
                        { title: "Engineer Name", data: "engr_name"},
                        { title: "Activity Reference #",  data: "ar_refNo" },
                        { title: "Activity Details",  data: "ar_activity" },
                        { title: "Reseller",  data: "ar_resellers" },
                        { title: "End User",  data: "ar_endUser" },
                        { title: "Category",  data: "report_name" },
                        { title: "Activity Type",  data: "type_name" },
                        { title: "Product Line",  data: "ProductLine" },
                        { title: "Status",  data: "aa_status" },
                        { title: "Created By",  data: "aa_created_by" },
                        { title: "Project Name",  data: "proj_name" },
                        { title: "Reseller Contact",  data: "rs_contact" },
                        { title: "End User Contact",  data: "eu_contact" },
                        { 
                            title: "Date Created",
                            data: "aa_date_created",
                            render: function(data, type, row) {
                                // Check if the data exists and is not null
                                if (data) {
                                    // Format the date using JavaScript Date object
                                    var date = new Date(data);
                                    var formattedDate = date.getFullYear() + '-' + (date.getMonth() + 1).toString().padStart(2, '0') + '-' + date.getDate().toString().padStart(2, '0');
                                    return formattedDate;
                                } else {
                                    return ''; // Return an empty string if data is null
                                }
                            }
                        },
                        { title: "Activity Done",  data: "ar_activityDone" },
                        { title: "Approver Name",  data: "aaa_name" }, 
                    ];

                    $('#activity-accept-table').DataTable(
                        {
                            scrollX: true,
                            data: response,
                            columns: columns
                        });
                },
                error: function (xhr, status, error) {
                    $('#loading').hide(); // Hide loading animation on error as well
                    console.error('AJAX error:', status, error);
                }
            });
        
    });
});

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





