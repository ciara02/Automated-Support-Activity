
// document.addEventListener('DOMContentLoaded', function() {
//     // Attach an event listener to the Filter button
//     document.getElementById('filterContainer').addEventListener('click', function() {
//         // Retrieve the values of startDate, endDate, and engineername
//         var startDate = document.getElementById('startDate').value;
//         var endDate = document.getElementById('endDate').value;
//         var engineerName = document.getElementById('engineername').value;

//         // Log the values to the console
//         console.log('From:', startDate, 'To:', endDate, 'Engineer:', engineerName);

//              // Show loading animation
//              $('#loading').show();

//         $.ajaxSetup({
//             headers: {
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//             }
//         });

//         // Send AJAX request to the controller
//         $.ajax({
//             url: '/tab-activity/index/searchActivityReport',  // update this URL as per your route
//             type: 'GET',
//             data:  {
//                 startDate: startDate,
//                 endDate: endDate,
//                 engineerName: engineerName
//             },
//             success: function (response) {
//                 console.log('Response from server:', response);
//                 $('#loading').hide();

//                 $('#datatable1').DataTable().clear().destroy();
//                 $('#datatable1 thead').empty();

//                 columns = [
//                     { title: "Date", data: "ar_activityDate" },
//                     { title: "Reference #", data: "ar_refNo" },
//                     { title: "Engineer Name", data: "engr_name" },
//                     { title: "From", data: "time_reported" },
//                     { title: "To", data: "time_exited" },
//                     { title: "Category", data: "report_name" },
//                     { title: "Activity Type", data: "type_name" },
//                     { title: "Product Line", data: "ProductLine" },
//                     { title: "Activity Details", data: "ar_activity" },
//                     { title: "Reseller", data: "ar_resellers" },
//                     { title: "Venue", data: "ar_venue" },
//                     { title: "Status", data: "status_name" },
//                     { title: "Program", data: "program_name" },
//                     { title: "Product Code", data: "ProductCode"},
//                 ];

//                 $('#datatable1').DataTable(
//                     {
//                         scrollX: true,
//                         data: response,
//                         columns: columns
//                     });
//             },
//             error: function (xhr, status, error) {
//                 $('#loading').hide(); // Hide loading animation on error as well
//                 console.error('AJAX error:', status, error);
//             }
//         });

//     });
// });


document.addEventListener('DOMContentLoaded', function() {
    // Attach an event listener to the Filter button
    document.getElementById('filterContainer').addEventListener('click', function() {
        // Retrieve the values of startDate, endDate, and engineername
        var startDate = document.getElementById('startDate').value;
        var endDate = document.getElementById('endDate').value;
        var engineerName = document.getElementById('engineername').value;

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
                data:  {
                    startDate: startDate,
                    endDate: endDate,
                    engineerName: engineerName
                },
                success: function (response) {
                    console.log('Response from server:', response);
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
                        { title: "Product Code", data: "ProductCode"},
                    ];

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
