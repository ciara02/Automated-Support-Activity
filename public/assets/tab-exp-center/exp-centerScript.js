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
    
    $('#expCenterTable tbody').on('click', '.clickable-row', function() {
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

        var data = $(this).data('refno').split('|');
        console.log('Data extracted:', data);
        var reseller_Contact = data[0];
        var endUser = data[1];
        var endUserLoc = data[2];
        var resellerPhone = data[3];
        var endUserPhone = data[4];
        var endUserInternal = data[5];
        var activityType = data[6];
        var timeReported = data[7];
        var timeExited = data[8];
        var timeExpected = data[9];
        var venue = data[10];
        var productCode = data[11];
        var participant = data[12];
        var position = data[13];
        var custReqrments = data[14];
        var actDone = data[15];
        var agreements = data[16];
        var startingDate = data[17];


        $('#resellers_contact').val(reseller_Contact);
        $('#endUser_contact').val(endUser);
        $('#endUser_Location').val(endUserLoc);
        $('#reseller_phone_email').val(resellerPhone);
        $('#endUser_phone_email').val(endUserPhone);
        $('#endUserInternal').val(endUserInternal);
        $('#activity_Type').val(activityType);
        $('#timeReportedto_Client').val(timeReported);
        $('#timeExitedto_Client').val(timeExited);
        $('#timeExpectedby_Client').val(timeExpected);
        $('#venue').val(venue);
        $('#productCode').val(productCode);
        $('#participant').val(participant);
        $('#position').val(position);
        $('#customerRequirementsTextarea').val(custReqrments);
        $('#actDoneTextarea').val(actDone);
        $('#AgreementsTextarea').val(agreements);
        $('#startingDate').val(startingDate);
        

    });
});