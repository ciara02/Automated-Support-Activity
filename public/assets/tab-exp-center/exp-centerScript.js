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
    var originalButtonsState;
    originalButtonsState = {
        saveButton: $('#saveExpbtn').css('display'),
        cancelButton: $('#cancelExpbtn').css('display'),
        completionButton: $('#completionExpbtn').css('display'),
        forwardButton: $('#ForwardExpbtn').css('display'),
        editButton: $('#editExpbtn').css('display'),
        cloneButton: $('#cloneExpModal').css('display')
    };
    function disableInputs() {
        // Disable text fields and dropdowns in modal header
        $('#experienceModal .modal-header input[type="text"], #experienceModal .modal-header select').prop('disabled', true);
        
        // Disable text fields and dropdowns in modal body
        $('#experienceModal .modal-body input[type="text"], #experienceModal .modal-body input[type="button"], #experienceModal .modal-body textarea, #experienceModal .modal-body input[type="file"], #experienceModal .modal-body input[type="radio"],#experienceModal .modal-body input[type="date"], #experienceModal .modal-body select,  #experienceModal .modal-body #participantsInputsContainer input,  #experienceModal .modal-body #pactionRecommendInputsContainer input, #experienceModal .modal-body #participantsInputsContainer button,  #experienceModal .modal-body #pactionRecommendInputsContainer button').prop('disabled', true);
        }

    function enableInputs() {
        // Enable text fields and dropdowns in modal header
        $('#experienceModal .modal-header input[type="text"], #experienceModal .modal-header select').prop('disabled', false);
        
        // Enable text fields and dropdowns in modal body
        $('#experienceModal .modal-body input[type="text"], #experienceModal .modal-body input[type="button"], #experienceModal .modal-body textarea, #experienceModal .modal-body input[type="file"], #experienceModal .modal-body input[type="radio"],#experienceModal .modal-body input[type="date"], #experienceModal .modal-body select,  #experienceModal .modal-body #participantsInputsContainer input,  #experienceModal .modal-body #pactionRecommendInputsContainer input, #experienceModal .modal-body #participantsInputsContainer button,  #experienceModal .modal-body #pactionRecommendInputsContainer button').not('#productCode').prop('disabled', false);
    }
    $('#expCenterTable tbody').on('click', '.clickable-row', function() {
       
        $('#experienceModal').modal('show');
        disableInputs();
        $('#NotSRFirstPart, .SRFirstPart, .resellerField, #addRemove, #attachment, #pendingNotSR, #sendTo, #clientCallTypePOC, #type1, #type2, #type3, #saveExpbtn, #cancelExpbtn, #completionExpbtn').hide();
        

        var row = $(this).closest('tr');
        var refNoClass = ".ar_refNo";
        var activityClass = ".ar_activity";
        var resellerClass = ".ar_resellers";
        var activityDateClass = ".ar_activityDate";
        var productLineClass = ".productLine_ExpCenter";
        var pendingproductLineClass = ".productLine_ExpCenter";
        var EngrNameClass = ".engr_ExpCenter";
        var ProgramNameClass = ".program_ExpCenter";

        var refNoValue = row.find(refNoClass).text().trim();
        $("#refNo").text("Reference No: " + refNoValue);
        $("#referenceNo").val(refNoValue);

        var activityValue = row.find(activityClass).text().trim();
        $("#activityTitle").val(activityValue);
       $('#activityName').val(activityValue);

        var resellerValue = row.find(resellerClass).text().trim();
        $("#resellers").val(resellerValue);

        var actDateValue = row.find(activityDateClass).text().trim();
        $("#date").val(actDateValue);
        $("#pendingdate").val(actDateValue);

        var prodLineValue = row.find(productLineClass).text().trim();
        var prodLineDropdown = $('#productLine');
        
        // Remove existing options (if any)
        prodLineDropdown.empty();
        
        // Split the fetched value into an array of individual values
        var prodLineValues = prodLineValue.split(',');
        console.log("prodLineValues:", prodLineValues);
        // Add options for each value
        prodLineValues.forEach(function(value) {
            prodLineDropdown.append(new Option(value.trim(), value.trim(), true, true));
        });
        
        // Trigger change event to update Select2 dropdown
        prodLineDropdown.trigger('change');
        $("#productLine").val(prodLineValues);

        var pendingproductLine = row.find(pendingproductLineClass).text().trim();
        $("#pendingproductLine").val(pendingproductLine);

        var EngrNameValue = row.find(EngrNameClass).text().trim();
        var engineersDropdown = $('#engineers');
        // Remove existing options (if any)
        engineersDropdown.empty();
        var engineerName = EngrNameValue.split(',');
        engineerName.forEach(function(value) {
            engineersDropdown.append(new Option(value.trim(), value.trim(), true, true));
               });
        // Trigger change event to update Select2 dropdown
        engineersDropdown.trigger('change');
        $("#engineers").val(engineerName);
        $("#pendingengr").val(EngrNameValue);

        var ProgramNameValue = row.find(ProgramNameClass).text().trim();
        $("#program_Name").val(ProgramNameValue);
        $("#pendingprogram_Name").val(ProgramNameValue);

        var data = $(this).data('refno').split('|');
        console.log('Data extracted:', data);
        var reseller_Contact = data[0];
        var endUser = data[1];
        var endUserLoc = data[2];
        var resellerPhone = data[3];
        var endUserPhone = data[4];
        var endUserInternal = data[5];
        var activityTypeName = data[6];
        var timeReported = data[7].trim();
        var timeExited = data[8].trim();
        var timeExpected = data[9].trim();
        var venue = data[10];
        var productCode = data[11];
        var custReqrments = data[12];
        var actDone = data[13];
        var agreements = data[14];
        var startingDate = data[15].trim();
        var reportValue = data[16];
        var statusValue = data[17];
        var pendingDetailsValue = data[18];
        var pendingOwnerValue = data[19];
        var requester = data[20];
        var instruction = data[21];
        var copyTo = data[22];
        var dateFiled = data[23].trim();
        var dateNeeded = data[24].trim();
        var artakeStatus = data[25]
        var ar_activityTypeValue = data[26];
        var ar_POCproductModel = data[27];
        var ar_POCassetOrCode = data[28];
        var ar_POCdateStart = data[29].trim();
        var ar_POCdateEnd = data[30].trim();
        var ar_title = data[31];
        var ar_examName = data[32];
        var ar_score = data[33].trim();
        var ar_examType = data[34].trim();
        var incentiveStatus = data[35].trim();
        var incentiveDetails = data[36].trim();
        var amount = data[37].trim();
        var ar_prodLearned = data[38].trim();
        var ar_trainingName = data[39].trim();
        var ar_location = data[40].trim();
        var ar_speakers = data[41].trim();
        var ar_attendeesBPs = data[42].trim();
        var ar_attendeesEUs = data[43].trim();
        var ar_attendeesMSI = data[44].trim();
        

                
        ///////////////////////////////////////////FETCH FILE /////////////////////////////////////////////////////////////////////

        // Clear the contents of #fetchFile
        $('#fetchFile').empty();

        // Your existing code for extracting attachment name and file type
        var attachments = data[45].trim();
        console.log('Attachment Name:', attachments);
        var attachmentParts = attachments.split('.');
        var attachmentName = attachmentParts.slice(0, -1).join('.'); // Join all parts except the last one
        var fileType = attachmentParts.slice(-1)[0];

        // Map file extensions to MIME types
        var mimeTypes = {
            'pdf': 'application/pdf',
            'png': 'image/png',
            'jpg': 'image/jpeg',
            'xlsx': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'svg': 'image/svg+xml',
            'doc': 'application/msword',
            'txt': 'text/plain'
            // Add more file types as needed
        };

        // Map file types to their corresponding image paths
        var imagePaths = {
            'png': '/assets/img/jpg.png',
            'pdf': '/assets/img/pdf.png',
            'jpg': '/assets/img/jpg.png',
            'xlsx': '/assets/img/excel.png',
            'svg':'/assets/img/jpg.png',
            'doc':'/assets/img/doc.png',
            'txt':'/assets/img/txt.png'
            // Add more file types and image paths as needed
        };
        var attachmentText = document.createElement("strong")
        var emptyAttachmentText = document.createElement("strong");
        attachmentText.textContent = "Attachment: ";


        // Determine MIME type based on file type
        var mimeType = mimeTypes[fileType] || 'application/octet-stream';

        // Create a Blob object representing the data to be downloaded
        var blob = new Blob([""], { type: mimeType });

        // Create a temporary URL for the Blob object
        var url = URL.createObjectURL(blob);

        // Create a download link
        var downloadLink = document.createElement("a");

        if (fileType in imagePaths) {
            // Create an image element
            var imageElement = document.createElement("img");

            // Set the source (URL) of the image based on the file type
            imageElement.src = imagePaths[fileType]; // Set the image source based on file type

            // Set the width and height of the image
            imageElement.style.width = "50px"; // Adjust the width as needed
            imageElement.style.height = "50px"; // Adjust the height as needed

            // Append the image element to the download link
            downloadLink.appendChild(imageElement);


        // Set download link attributes
        downloadLink.href = url;
        downloadLink.download =  attachmentName  // Set the file name
        // Apply CSS styles to the download link
        downloadLink.style.display = "block"; // Make it a block-level element
        downloadLink.style.textAlign = "center"; // Center-align the contents
        downloadLink.style.marginBottom = "10px"; // Add some margin below the link

        // Append the text node to #fetchFile
        $('#fetchFile').append(attachmentText);
        // Append the download link to #fetchFile
        $('#fetchFile').append(downloadLink);

        // Create a span element for the attachment name
        var attachmentSpan = document.createElement("span");
        attachmentSpan.textContent = attachmentName + "." + fileType;

        // Apply CSS styles to the attachment span
        attachmentSpan.style.display = "inline-block"; // Make it behave like a block element
        attachmentSpan.style.maxWidth = "300px" // Allow the name to wrap onto the next line
        attachmentSpan.style.verticalAlign = "middle"; // Align vertically to the middle
        attachmentSpan.style.fontSize = "inherit"; // Inherit font size from parent (same size as image)


        // Append the attachment name to #fetchFile
        $('#fetchFile').append(attachmentSpan);
        } else {
            // Set link text for other file types
            emptyAttachmentText.textContent = "Attachment: ";
            $('#fetchFile').append(emptyAttachmentText);
        }
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        //input results
        $("#resellers_contact").val(reseller_Contact);
        $("#endUser_contact").val(endUser);
        $("#endUser_Location").val(endUserLoc);
        $("#reseller_phone_email").val(resellerPhone);
        $("#endUser_phone_email").val(endUserPhone);
        $("#endUserInternal").val(endUserInternal);
        $("#activity_Type").val(activityTypeName);
        if(activityTypeName === ''){
            $("#activitytypeModalshow").hide();
        }

        var timeReportedtoDropdown = $('#timeReportedto_Client');
        // Remove existing options (if any)
        timeReportedtoDropdown.empty();
        // Add the new engineer option
        timeReportedtoDropdown.append(new Option(timeReported, timeReported, true, true));
        // Trigger change event to update Select2 dropdown
        timeReportedtoDropdown.trigger('change');
        $("#timeReportedto_Client").val(timeReported);

        var timeExitedDropdown = $('#timeExitedto_Client');
        // Remove existing options (if any)
        timeExitedDropdown.empty();
        // Add the new engineer option
        timeExitedDropdown.append(new Option(timeExited, timeExited, true, true));
        // Trigger change event to update Select2 dropdown
        timeExitedDropdown.trigger('change');
        $("#timeExitedto_Client").val(timeExited);

        var timeExpectedDropdown = $('#timeExpectedby_Client');
        // Remove existing options (if any)
        timeExpectedDropdown.empty();
        // Add the new engineer option
        timeExpectedDropdown.append(new Option(timeExpected, timeExpected, true, true));
        // Trigger change event to update Select2 dropdown
        timeExpectedDropdown.trigger('change');
        $("#timeExpectedby_Client").val(timeExpected);

        $("#venue").val(venue);
        $("#productCode").val(productCode);
        $("#customerRequirementsTextarea").val(custReqrments);
        $("#actDoneTextarea").val(actDone);
        $("#AgreementsTextarea").val(agreements);
        // $("#startingDate").val(startingDate);
        // $("#detailsActionPlan").val(pendingDetailsValue);
        // $("#ownerActionPlan").val(pendingOwnerValue);
        $("#Requester").val(requester);
        $("#specialInstruction").val(instruction);
        $("#copyTo").val(copyTo);
        $("#dateFiled").val(dateFiled);
        $("#dateNeeded").val(dateNeeded);
        $("#prodModel").val(ar_POCproductModel);
        $("#assetCode").val(ar_POCassetOrCode);
        $("#dateStart").val(ar_POCdateStart);
        $("#dateEndPOC").val(ar_POCdateEnd);
        $("#type1_Title").val(ar_title);
        $("#type1_Exam").val(ar_examName);
        $("#techProdLearned").val(ar_prodLearned);
        $("#trainingName").val(ar_trainingName);
        $("#location").val(ar_location);
        $("#speaker").val(ar_speakers);

        // attendees
        if (ar_attendeesBPs === "1") {
            document.getElementById("chbBPs").checked = true;
        }
            
        if (ar_attendeesEUs === "1") {
            document.getElementById("chbEUs").checked = true;
        }
            
        if (ar_attendeesMSI === "1") {
            document.getElementById("chbMSI").checked = true;
        }


        // takestatus
        var takesOption;
        if (artakeStatus == 1) {
            takesOption = "take1";
        } else if (artakeStatus == "nth") {
            takesOption = "ntTake";
        } else if (parseInt(artakeStatus) > 1) {
            takesOption = "take2";
        } else {
            takesOption = "";
        }
        console.log("Mapped value:", takesOption);
        
        

        var scoreOption;
        switch (ar_score) {
            case "Passed":
                scoreOption = "passed";
                break;
            case "Failed":
                scoreOption = "failed";
                break;
            default:
                scoreOption = "";
        }
        

        // exam Type
        var examTypeOption;

        switch (ar_examType) {
            case "1":
                examTypeOption = "promTech";
                break;
            case "2":
                examTypeOption = "promSales";
                break;
            case "3":
                examTypeOption = "olTech";
                break;
            case "4":
                examTypeOption = "olSales";
                break;
            default:
                examTypeOption = "";
        }
       

        // Incentive
         var optionValue;
        switch (incentiveStatus) {
            case "1":
                optionValue = "request";
                break;
            case "2":
                optionValue = "collected";
                break;
            case "3":
                optionValue = "noIncentive";
                break;
            default:
                optionValue = ""; // Handle unknown values
                break;
        }
        var optionDetails;
        switch (incentiveDetails) {
            case "1":
                optionDetails = "complex1";
                break;
            case "2":
                optionDetails = "complex2";
                break;
            case "3":
                optionDetails = "simple1";
                break;
            case "4":
                optionDetails = "simple2";
                break;
            case "5":
                optionDetails = "suppComp1";
                break;
            case "6":
                optionDetails = "suppComp2";
                break;
            case "7":
                optionDetails = "suppSimp1";
                break;
            case "8":
                optionDetails = "suppSimp2";
                break;
            default:
                optionDetails = "";
        }

        var optionReport;
        switch (reportValue) {
            case "1":
                optionReport = "suppReq";
                break;
            case "2":
                optionReport = "suppSer";
                break;
            case "3":
                optionReport = "client";
                break;
            case "4":
                optionReport = "internal";
                break;
            case "5":
                optionReport = "partner";
                break;
            case "6":
                optionReport = "suppAct";
                break;
            case "7":
                optionDetails = "skillDev";
                break;
            case "8":
                optionReport = "others";
                break;
            default:
                optionReport = "";
        }

        var optionStatus;
        switch (statusValue) {
            case "1":
                optionStatus = "pending";
                break;
            case "2":
                optionStatus = "cancelled";
                break;
            case "4":
                optionStatus = "activity_created";
                break;
            case "5":
                optionStatus = "completed";
                break;
        }

        // amount
        if (amount === "0") {
            amount = "NA";
        }

        // dropdown result
        $("#amount").val(amount);
        $("#takeStatusDropdown").val(takesOption);
        $("#scoreDropdown").val(scoreOption);
        $("#examTypeDropdown").val(examTypeOption);
        $("#incentiveStatusDropdown").val(optionValue);
        $("#incentiveDetailsDropdown").val(optionDetails);
        $("#reportDropdown").val(optionReport);
        $("#statusDropdown").val(optionStatus);

        // condition for modal show 
        if (reportValue == 1 && statusValue == 1) {
            $(".SRFirstPart, .resellerField").show();
        } else if(reportValue == 1 && statusValue !=1){
            $(".SRFirstPart, #pendingNotSR, #actSummaryHeader, #timeReported, #timeExited, #timeVenue, .resellerField, #addRemove, #attachment").show();
        }else if((reportValue == 2 || reportValue == 3 || reportValue == 4 || reportValue == 5 || reportValue == 6) && statusValue == 1){
            if(reportValue != 4 ){  
             $('.resellerField').show();
            }
            $("#NotSRFirstPart, #pendingNotSR, #actSummaryHeader, #timeReported, #timeExited, #timeVenue").show();
            console.log("First condition: reportValue = " + reportValue + ", statusValue = " + statusValue);
        } else if((reportValue == 2 || reportValue == 3 || reportValue == 4 || reportValue == 5 || reportValue == 6) && statusValue != 1) { //For remaining that NOT PENDING
            if(reportValue != 4 ){
               
                $('.resellerField').show(); 
            }
            $("#NotSRFirstPart, #pendingNotSR, #actSummaryHeader, #timeReported, #timeExited, #timeVenue, #addRemove, #attachment").show();
            console.log("First condition: reportValue = " + reportValue + ", statusValue = " + statusValue);
        } else if(reportValue == 7 ) { //For Skills Development
            $("#NotSRFirstPart, #attachment, #pendingNotSR").show();
            $("#actSummaryHeader, #timeReported, #timeExited, #timeVenue").hide();
            console.log("First condition: reportValue = " + reportValue + ", statusValue = " + statusValue);
        } else if(reportValue == 8) { //For Others
            $("#NotSRFirstPart, #pendingNotSR, #actSummaryHeader, #timeReported, #timeExited, #timeVenue, #attachment").show();
        }
        
        if(reportValue == 3 && ar_activityTypeValue == 9) {
            $("#clientCallTypePOC").show(); 
            console.log("First condition: reportValue = " + reportValue + ", activityType = " + ar_activityTypeValue);
        }

        if(ar_activityTypeValue == 33 || ar_activityTypeValue == 34) {
            $('#type1').show();
        } else if(ar_activityTypeValue == 35) {
            $('#type2').show();
        } else if(ar_activityTypeValue >= 36 && ar_activityTypeValue <= 42) {
            $('#type3').show();
        }

        if(statusValue == 5 && (reportValue!= 7 && reportValue != 8)){
            $('#completionExpbtn').show();
        }   
    });
         function cloneModal() {
        // Get selected values from original modal dropdowns
        var reportValue = $('#reportDropdown').val();
        var statusValue = $('#statusDropdown').val();
    
        // Clone modal content including header
        var clonedModal = $('#experienceModal').clone();
    
        // Append cloned modal to the body
        $('body').append(clonedModal);
    
    
            // Set selected values in cloned modal dropdowns
            clonedModal.find('#reportDropdown').val(reportValue);
            clonedModal.find('#statusDropdown').val(statusValue);
        
            // Show the cloned modal
            clonedModal.modal('show');
        
            clonedModal.on('hidden.bs.modal', function () {
                disableInputs();
                // Restore the original state of the buttons
                $('#saveExpbtn').hide();
                $('#cancelExpbtn').hide();
                $('#ForwardExpbtn').css('display', originalButtonsState.forwardButton);
                $('#editExpbtn').css('display', originalButtonsState.editButton);
                $('#cloneExpModal').css('display', originalButtonsState.cloneButton);

                            // Get the value of the report dropdown in the cloned modal
                var clonedReportValue = clonedModal.find('#reportDropdown').val();

                // Use the clonedReportValue in your switch case
                switch (clonedReportValue) {
                    case "suppReq":
                        clonedReportValue = "1";
                        break;
                    case "suppSer":
                        clonedReportValue = "2";
                        break;
                    case "client":
                        clonedReportValue = "3";
                        break;
                    case "internal":
                        clonedReportValue = "4";
                        break;
                    case "partner":
                        clonedReportValue = "5";
                        break;
                    case "suppAct":
                        clonedReportValue = "6";
                        break;
                    case "skillDev":
                        clonedReportValue = "7";
                        break;
                    case "others":
                        clonedReportValue = "8";
                        break;
                    default:
                        clonedReportValue = "";
                        break;
                }

                switch (statusValue) {
                    case "completed":
                        statusValue = "5";
                        break;
                }

                 
                if (statusValue == 5 && (clonedReportValue != 7 && clonedReportValue != 8)) {
                    $('#completionExpbtn').css('display', originalButtonsState.completionButton);
                    console.log("Showing completionExpbtn.");
                }
                else {
                    console.log("Not showing completionExpbtn. Status:", statusValue, "Report:", clonedReportValue);
                }
            });
        }
        
        // Bind click event handler for the "Clone" button outside of the row click event handler
        $('#experienceModal').on('click', '#cloneExpModal', function() {
            // Call the cloneModal function when the "Clone" button is clicked
            cloneModal();
            $('#saveExpbtn, #cancelExpbtn').show();
            $('#completionExpbtn,#ForwardExpbtn,#editExpbtn, #cloneExpModal').hide();
            enableInputs();
        });

        $('#editExpbtn').click(function() {
            enableInputs();
            $('#cancelExpbtn,#sendTo, #saveExpbtn').show(); // Show the "Cancel" button
            $('#completionExpbtn, #ForwardExpbtn, #editExpbtn, #cloneExpModal').hide(); // Hide other buttons

        });
        
        $('#cancelExpbtn').click(function() {
            // Restore the original state of the buttons
            $('#saveExpbtn').hide();
            $('#cancelExpbtn').hide();
            $('#ForwardExpbtn').css('display', originalButtonsState.forwardButton);
            $('#editExpbtn').css('display', originalButtonsState.editButton);
            $('#cloneExpModal').css('display', originalButtonsState.cloneButton);

            if(statusValue == 5 && (clonedReportValue!= 7 && clonedReportValue != 8)){
                $('#completionExpbtn').css('display', originalButtonsState.completionButton);
            }   
        });

        $('#experienceModal').on('hidden.bs.modal', function () {
            disableInputs();
            // Restore the original state of the buttons
            $('#saveExpbtn').hide();
            $('#cancelExpbtn').hide();
            $('#ForwardExpbtn').css('display', originalButtonsState.forwardButton);
            $('#editExpbtn').css('display', originalButtonsState.editButton);
            $('#cloneExpModal').css('display', originalButtonsState.cloneButton);
        });

         $('#ForwardExpbtn').click(function() {
        // Show the forwardFormModal
        $('#forwardFormModal').modal('show');
    
        // Adjust the z-index of the existing modal to be behind the overlay
        $('#experienceModal').css('z-index', '1039'); // Adjust the z-index value as needed
    });
    $('#forwardFormModal').on('hidden.bs.modal', function () {
        // Reset the z-index of the existing modal
        $('#experienceModal').css('z-index', ''); // Reset to default
    });

    
    
});

$(document).ready(function() {
    // Set up CSRF token for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#expCenterTable tbody').on('click', '.clickable-row', function() {
        var row = $(this);
        var refNoClass = ".ar_refNo";
        var refNoValue = row.find(refNoClass).text()
                
        $.ajax({
            url: '/tab-experience-center/getParticipantsName',
            method: 'POST',
            data: {
                refNo: refNoValue
            },
          
            success: function (response) {
                console.log('Success', response);
                console.log('RefNo: ', refNoValue);
                // Empty the container first
                $("#participantsInputsContainer").empty();
                // Check if both participant and position arrays are empty
                if (response.length === 1 && response[0].participant.length === 0 && response[0].position.length === 0) {
                    // If both arrays are empty, display the default HTML structure
                    var defaultHTML = '<div class="col-md-12 d-flex align-items-center gap-2 mt-2">\
                        <input type="text" class="form-control" placeholder="Enter Participant" value="" disabled>\
                        <input type="text" class="form-control" placeholder="Enter Position" value="" disabled>\
                        <button type="button" class="btn btn-info add-button" disabled>Add</button> \
                        <button type="button" class="btn btn-danger remove-button" disabled>Remove</button> \
                        </div>';
                    // Append default HTML to the container
                    $("#participantsInputsContainer").append(defaultHTML);
                } else {
                    // If there is data, populate the container with participants
                    // Append Participant and Position titles outside the loop
                 
                    // Loop through the response data to populate input fields
                    response.forEach(function (participantData) {
                        participantData.participant.forEach(function(participant, index) {
                            var position = participantData.position[index];
                            var inputHTML = '<div class="col-md-12 d-flex align-items-center gap-2 mt-2">\
                                <input type="text" class="form-control" placeholder="Enter Participant"\
                                value="' + participant + '" required disabled>\
                                <input type="text" class="form-control" placeholder="Enter Position"\
                                    value="' + position + '" required disabled>\
                                <button type="button" class="btn btn-info add-button"  disabled>Add</button> \
                                <button type="button" class="btn btn-danger remove-button"  disabled>Remove</button> \
                                </div>';
                            // Append it to the container
                            $("#participantsInputsContainer").append(inputHTML);
                    
                        });
                    });

                   
                }

             },
            
            error: function (xhr, status, error) {
                console.error('Error:', xhr.responseText);
            }
        });
    });

      // Delegate the click event handling to a static parent element
      $("#participantsInputsContainer").on("click", ".add-button", function() {
        // Clone the last input fields and append them to the container
        var clonedFields = $(this).closest('.col-md-12').clone();
        clonedFields.find('input[type="text"]').val(''); // Clear input values
        $("#participantsInputsContainer").append(clonedFields);
    });

    $("#participantsInputsContainer").on("click", ".remove-button", function() {
        // Check if there's only one container
        if ($("#participantsInputsContainer .col-md-12").length === 1) {
            // Show a message instead of removing the container
            alert("Cannot remove the only participant.");
        } else {
            // Remove the parent container of the clicked button
            $(this).closest('.col-md-12').remove();
        }
    });
});

$(document).ready(function() {
    // Set up CSRF token for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#expCenterTable tbody').on('click', '.clickable-row', function() {
        var row = $(this);
        var refNoClass = ".ar_refNo";
        var refNoValue = row.find(refNoClass).text()
                
        $.ajax({
            url: '/tab-experience-center/actionPlanRecommendation',
            method: 'POST',
            data: {
                refNo: refNoValue
            },
          
            success: function(response) {
                console.log('Success', response);
                console.log('RefNo: ', refNoValue);
                // Empty the container first
                $("#pactionRecommendInputsContainer").empty();
                // Check if response is empty
                if (response.length === 1 && response[0].targetDate.length === 0 && response[0].planDetails.length === 0 && response[0].planOwner.length === 0) {
                    // If response is empty, display the default HTML structure
                    var defaultactionHTML = '<div class="col-md-12 d-flex align-items-center gap-2 mt-2">\
                        <input type="text" class="form-control" placeholder="Enter Starting Date" disable value="" >\
                        <input type="text" class="form-control" placeholder="Enter Details" disabled value="" >\
                        <input type="text" class="form-control" placeholder="Enter Owner" disabled value="" >\
                        <button type="button" class="btn btn-info add-button" disabled >Add</button> \
                        <button type="button" class="btn btn-danger remove-button" disabled >Remove</button> \
                        </div>';
                    // Append default HTML to the container
                    $("#pactionRecommendInputsContainer").append(defaultactionHTML);

                   

                    
                } else {
                    // Loop through the response data to populate input fields
                    response.forEach(function(activityReport) {
                        activityReport.targetDate.forEach(function(targetDate, index) {
                            var planDetails = activityReport.planDetails[index];
                            var planOwner = activityReport.planOwner[index];

                              // Check if planDetails, targetDate, and planOwner are null or empty
                                if (!planDetails) {
                                    planDetails = 'N/A';
                                }
                                if (!targetDate) {
                                    targetDate = 'N/A';
                                }
                                if (!planOwner) {
                                    planOwner = 'N/A';
                                }

                            var inputHTML = '<div class="col-md-12 d-flex align-items-center gap-2 mt-2 actionPlan">\
                                <input type="text" class="form-control" placeholder="Enter Starting Date"\
                                value="' + targetDate + '" required disabled>\
                                <input type="text" class="form-control" placeholder="Enter Details"\
                                    value="' + planDetails + '" required disabled>\
                                <input type="text" class="form-control" placeholder="Enter Owner"\
                                    value="' + planOwner + '" required disabled>\
                                <button type="button" class="btn btn-info add-button"  disabled>Add</button> \
                                <button type="button" class="btn btn-danger remove-button"  disabled>Remove</button> \
                                </div>';
                            // Append it to the container
                            $("#pactionRecommendInputsContainer").append(inputHTML);

                        });
                    });
                
                }
            },
            
            
            error: function (xhr, status, error) {
                console.error('Error:', xhr.responseText);
            }
        });
    });

      // Delegate the click event handling to a static parent element
      $("#pactionRecommendInputsContainer").on("click", ".add-button", function() {
        // Clone the last input fields and append them to the container
        var clonedActionFields = $(this).closest('.actionPlan').clone();
        clonedActionFields.find('input[type="text"]').val(''); // Clear input values
        $("#pactionRecommendInputsContainer").append(clonedActionFields);
    });

    $("#pactionRecommendInputsContainer").on("click", ".remove-button", function() {
        // Check if there's only one container
        if ($("#pactionRecommendInputsContainer .actionPlan").length === 1) {
            // Show a message instead of removing the container
            alert("Cannot remove the only Recommendation/Action Plan.");
        } else {
            // Remove the parent container of the clicked button
            $(this).closest('.actionPlan').remove();
        }
    });

});

$(document).ready(function () {
    $('#experienceModal').on('shown.bs.modal', function () {
        $('#engineers').select2({
            minimumResultsForSearch: Infinity,
            width: '60%',
            dropdownParent: $('#experienceModal .modal-content'),
            dropdownCssClass: 'custom-select2-dropdown',
            multiple: true,
            ajax: {
                url: '/tab-activity/create-activity/getEngineers',
                dataType: 'json',
                delay: 250,
                processResults: function (response) {
                    // Check if response is an array
                    if (Array.isArray(response.data)) {
                        // Map the array data to Select2 format
                        return {
                            results: response.data.map(function (EngrNameValue) {
                                return {
                                    id: EngrNameValue,
                                    text: EngrNameValue
                                };
                            })
                        };
                    } else {
                        console.error('Response data is not an array:', response.data);
                        return { results: [] };
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching engineers:', error);
                }
            }
        });
    });
});

$(document).ready(function () {
    $('#experienceModal').on('shown.bs.modal', function () {
    // Initialize Select2 for the engineers dropdown
    $('.get_time').select2({
        minimumResultsForSearch: Infinity,
            width: '50%',
            dropdownParent: $('#experienceModal .modal-content'),
            dropdownCssClass: 'custom-select2-dropdown',
            multiple: true,
        ajax: {
            url: '/tab-activity/create-activity/getTime',
            dataType: 'json',
            // delay: 250, // Delay in milliseconds before making the request
            data: function (params) {
                return {
                    term: params.term, // Pass the search term to the server
                };
            },
            processResults: function (response) {
                // Check if response is an array
                if (Array.isArray(response.data)) {
                    // Map the array data to Select2 format
                    return {
                        results: response.data.map(function (getTime) {
                            return {
                                id: getTime,
                                text: getTime
                            };
                        })
                    };
                }
            }
        },
  
    });
  });
});

$(document).ready(function () {
    $('#experienceModal').on('shown.bs.modal', function () {
    $('.getproductLine').select2({
        width: '100%',
        dropdownParent: $('#experienceModal .modal-content'),
        dropdownCssClass: 'custom-select2-dropdown',
        multiple: true,
        ajax: {
            url: '/tab-experience-center/productLine/getProductline', // URL to your Laravel route that handles product line search
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    term: params.term // Term entered by the user
                };
            },
            processResults: function (response) {
                // Check if response is an array
                if (Array.isArray(response.data)) {
                    // Map the array data to Select2 format
                    return {
                        results: response.data.map(function (getProductline) {
                            return {
                                id: getProductline.flex_value_id, // Assuming 'flex_value_id' is the id
                                text: getProductline.description
                            };
                        })
                    };
                } else {
                    console.error('Response data is not an array:', response.data);
                    return { results: [] };
                }
            },
            error: function (xhr, status, error) {
                console.error('Error fetching product lines:', error);
            }
        }
    });
});
});
