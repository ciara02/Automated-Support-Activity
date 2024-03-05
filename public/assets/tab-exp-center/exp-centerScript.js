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
    
        var row = $(this).closest('tr');
        var refNoClass = ".ar_refNo";
        var activityClass = ".ar_activity";
        var resellerClass = ".ar_resellers";
        var activityDateClass = ".ar_activityDate";
        var productLineClass = ".productLine_ExpCenter";
        var EngrNameClass = ".engr_ExpCenter";
        var ProgramNameClass = ".program_ExpCenter";

        var refNoValue = row.find(refNoClass).text().trim();
        $("#refNo").text("Reference No: " + refNoValue);

        var activityValue = row.find(activityClass).text().trim();
        $("#activityTitle").val(activityValue);

        var resellerValue = row.find(resellerClass).text().trim();
        $("#resellers").val(resellerValue);

        var actDateValue = row.find(activityDateClass).text().trim();
        $("#date").val(actDateValue);

        var prodLineValue = row.find(productLineClass).text().trim();
        $("#productLine").val(prodLineValue);

        var EngrNameValue = row.find(EngrNameClass).text().trim();
        $("#engr").val(EngrNameValue);

        var ProgramNameValue = row.find(ProgramNameClass).text().trim();
        $("#program_Name").val(ProgramNameValue);
    });
});