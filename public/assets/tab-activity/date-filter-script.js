$(document).ready(function () {
    // Function to disable dateFrom if StartDate is empty
    function disableDateTo() {
        var startDate = $("#startDate").val();
        if (startDate === "") {
            $("#endDate").prop("disabled", true);
            $("#endDate").val("");
        } else {
            $("#endDate").prop("disabled", false);
        }
    }
    // Call the function initially
    disableDateTo();

    // Event listener for changes in StartDate
    $("#startDate").change(function () {
        disableDateTo();
    });

    // Event listener for changes in EndDate
    $("#endDate").change(function () {
        // Date Restriction
        var dateFrom = new Date($("#startDate").val());
        var dateTo = new Date($("#endDate").val());

        // Check if dateFrom is greater than dateTo
        if (dateFrom > dateTo) {

            alert("End date cannot be earlier than start date.");

            $("#endDate").val("");
        }
    });
});



document.addEventListener('DOMContentLoaded', function () {
    // Attach an event listener to the Filter button
    document.getElementById('filterContainer').addEventListener('click', function () {
        // Retrieve the values of startDate, endDate, and engineername
        var startDate = document.getElementById('startDate').value;
        var endDate = document.getElementById('endDate').value;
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
            document.getElementById('startDate').value = startDate;
            document.getElementById('endDate').value = endDate;
            document.getElementById('engineername').value = engineerName;
        }

        // Parse the startDate and endDate to JavaScript Date objects
        var parsedStartDate = new Date(startDate);
        var parsedEndDate = new Date(endDate);

        // Calculate the difference in days between endDate and startDate
        var timeDifference = parsedEndDate.getTime() - parsedStartDate.getTime();
        var daysDifference = timeDifference / (1000 * 3600 * 24);

        // Check if the difference is greater than 365 days (1 year)
        if (daysDifference > 365) {
            // Show alert if the difference is greater than 1 year
            alert('Please select a date range within one year.');
        } else {
            // Proceed with AJAX request if the difference is within 1 year
            // Show loading animation
            $('#loading').show();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Send AJAX request to the controller
            $.ajax({
                url: '/tab-activity/index/searchActivityReport',  // update this URL as per your route
                type: 'GET',
                data: {
                    startDate: startDate,
                    endDate: endDate,
                    engineerName: engineerName
                },
                success: function (response) {
                    console.log('Response from server:', response);
                    restoreInputValues();

                    $('#loading').hide();

                    $('#datatable1').DataTable().clear().destroy();
                    $('#datatable1 thead').empty();

                    columns = [
                        { title: "Date", data: "ar_activityDate" },
                        { title: "Reference #", data: "ar_refNo" },
                        { title: "Engineer Name", data: "engr_name" },
                        { title: "From", data: "time_reported" },
                        { title: "To", data: "time_exited" },
                        { title: "Category", data: "report_name" },
                        { title: "Activity Type", data: "type_name" },
                        { title: "Product Line", data: "ProductLine" },
                        { title: "Activity Details", data: "ar_activity" },
                        { title: "Reseller", data: "ar_resellers" },
                        { title: "Venue", data: "ar_venue" },
                        { title: "Status", data: "status_name" },
                        { title: "Program", data: "program_name" },
                        { title: "Product Code", data: "ProductCode" },
                    ];

                    // Update ProductLine data
                    columns.forEach(function (column) {
                        if (column.data === "ProductLine") {
                            column.render = function (data, type, row) {
                                // 'data' here will be the concatenated ProductLine
                                return data; // You may customize the rendering as needed
                            };
                        }
                    });

                    $('#datatable1').DataTable(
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
        }
    });
});
