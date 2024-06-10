$(document).ready(function () {
    var table = $('#certificationTable').DataTable({
        dom: 'Bfrtip',
        buttons: [{
            text: '<span>Excel</span>',
            extend: 'excel',
            className: 'link-excel btn btn-success',
            filename: function () {
                var currentDate = new Date();
                var formattedDate = currentDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                return 'ASA_Certification_Report_' + formattedDate;
            }
        }],
        responsive: true,
        deferRender: true,
        scrollX: true,
        scrollCollapse: true,
        fixedColumns: true,
        colReorder: true // Enable ColReorder extension
    });
    var originalColumnOrder = table.colReorder.order();

    $('#perCertDropdown').on('change', function () {
        var filterValue = $(this).val();
        console.log("Dropdown value selected:", filterValue);

        // Define column orders for each filter value
        var columnOrder;
        if (filterValue === "inc_Status") {
            // Restore the original column order
            table.colReorder.order(originalColumnOrder);
            columnOrder = originalColumnOrder;
        } else if (filterValue === "per_Engr") {
            columnOrder = [3, 1, 2, 4, 5, 6, 7, 8, 9, 10, 11, 12, 0]; // Define the order of columns for 'per_Engr'
        } else if (filterValue === "per_Product") {
            columnOrder = [8, 1, 2, 3, 4, 5, 6, 7, 9, 10, 11, 12, 0]; // Define the order of columns for 'per_Product'
        }

        // Reorder table columns based on the selected filter value
        table.colReorder.reset();
        table.colReorder.order(columnOrder);

        var href = "/tab-certifications/print/";
        if (columnOrder) {
            href += columnOrder.join(',');
        }
        $('.btn-print').attr('href', href);
    });

    // Initialize the href attribute on page load with the original column order
    var initialHref = "/tab-certifications/print/";
    if (originalColumnOrder) {
        initialHref += originalColumnOrder.join(',');
    }
    $('.btn-print').attr('href', initialHref);


    //Highlight clicked row
    $('#certificationTable td').on('click', function () {

        // Remove previous highlight class
        $(this).closest('table').find('tr.highlight').removeClass('highlight');

        // add highlight to the parent tr of the clicked td
        $(this).parent('tr').addClass("highlight");
    });

    //clickable row
    // Handle click event on table row
    $(document).on('click', '.clickable-row', function () {
    
        var row = $(this).closest('tr');
        var releaseStatusClass = ".release-status";
        var incentiveStatusClass = ".incentive-status";
        var dateClass = ".date";
        var engineerClass = ".engr";
        var typeClass = ".type";
        var examTypeClass = ".exam_type";
        var incentiveDetailsClass = ".incentive-details";
        var amountClass = ".amt";
        var productLineClass = ".prod_Line";
        var titleClass = ".inc_title";
        var examCodeClass = ".exam_code";
        var scoreClass = ".score";

        var data = $(this).data('refno').split('|');
        console.log('Data extracted:', data); // Verify the data extracted

        var refNo = data[0];
        var productCodes = data[1].split(', '); // Split multiple product codes by comma and space
        
        var programName = data[2].trim();
        var programDropdown = $('#program');
        // Remove existing options (if any)
        programDropdown.empty();
        // Add the new engineer option
        programDropdown.append(new Option(programName, programName, true, true));
        // Trigger change event to update Select2 dropdown
        programDropdown.trigger('change');

        var reportName = data[3].trim();
        var status_report = data[4].trim();
        var attachments = data[5].trim();
        var ar_activityName = data[6].trim();

//////////////////////////////////////////FETCH FILE /////////////////////////////////////////////////////////////////////

// Clear the contents of #fetchFile
$('#fileDisplay').empty();

// Your existing code for extracting attachment name and file type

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
$('#fileDisplay').append(attachmentText);
// Append the download link to #fetchFile
$('#fileDisplay').append(downloadLink);

// Create a span element for the attachment name
var attachmentSpan = document.createElement("span");
attachmentSpan.textContent = attachmentName + "." + fileType;

// Apply CSS styles to the attachment span
attachmentSpan.style.display = "inline-block"; // Make it behave like a block element
attachmentSpan.style.maxWidth = "300px" // Allow the name to wrap onto the next line
attachmentSpan.style.verticalAlign = "middle"; // Align vertically to the middle
attachmentSpan.style.fontSize = "inherit"; // Inherit font size from parent (same size as image)


// Append the attachment name to #fetchFile
$('#fileDisplay').append(attachmentSpan);
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        // Update modal content with reference number
        $('#reference_no').text('Reference No: ' + refNo);

        // Update product code textarea if product codes are available
        if (productCodes.length > 0) {
            var productCodesString = productCodes.join('\n'); // Join product codes into a single string separated by newline
            $('#productCodes').val(productCodesString);
        } else {
            // Handle case where no product codes are available
            $('#productCodes').val('N/A');
        }


        var reportdropdownOption;
        switch (reportName) {
            case "Support Request":
                reportdropdownOption = "Support Request";
                break;
            case "iSupport Services":
                reportdropdownOption = "iSupport Services";
                break;
            case "Client Calls":
                reportdropdownOption = "Client Calls";
                break;
            case "Internal Enablement":
                reportdropdownOption = "Internal Enablement";
                break;
            case "Partner Enablement/Recruitment":
                reportdropdownOption = "Partner Enablement/Recruitment";
                break;
            case "Supporting Activity":
                reportdropdownOption = "Supporting Activity";
                break;
            case "Skills Development":
                reportdropdownOption = "Skills Development";
                break;
            case "Others":
                reportdropdownOption = "Others";
                break;
            default:
                console.log('Unknown report name:', reportName); // Debugging statement
                // Set a default option value in case of unknown report name
                reportdropdownOption = ""; // You can set it to any default value as needed
                break;
        }

        console.log('Dropdown value:', reportdropdownOption); // Corrected the variable name
        $('#reportDropdown1').val(reportdropdownOption);

        var statusdropdownOption;
        switch (status_report) {
            case "Pending":
                statusdropdownOption = "Pending";
                break;
            case "Cancelled":
                statusdropdownOption = "Cancelled";
                break;
            case "Activity Report being created":
                statusdropdownOption = "Activity Report being created";
                break;
            case "Completed":
                statusdropdownOption = "Completed";
                break;
            default:
                console.log('Unknown status:', status_report); // Debugging statement
                // Set a default option value in case of unknown status
                statusdropdownOption = ""; // You can set it to any default value as needed
                break;
        }

        console.log('Dropdown value:', statusdropdownOption); // Debugging statement
        $('#statusDropdown1').val(statusdropdownOption);


        // Get data from the clicked row
        var releaseStatus = row.find(releaseStatusClass).text().trim();
        var incentiveStatus = row.find(incentiveStatusClass).text().trim();
        console.log("Incentive Status:", incentiveStatus);
        var optionValue;
        switch (incentiveStatus) {
            case "For HR Request":
                optionValue = "1";
                break;
            case "Collected":
                optionValue = "2";
                break;
            case "No Incentive":
                optionValue = "3";
                break;
            default:
                optionValue = ""; // Handle unknown values
                break;
        }
        var date = row.find(dateClass).text().trim();

        var engineer = row.find(engineerClass).text().trim();
        console.log("Engineer name:", engineer);
        var engineersDropdown = $('#engineers_modal_two');
        // Remove existing options (if any)
        engineersDropdown.empty();
        // Add the new engineer option
        engineersDropdown.append(new Option(engineer, engineer, true, true));
        // Trigger change event to update Select2 dropdown
        engineersDropdown.trigger('change');

        var activityType = row.find(typeClass).text().trim();
        var activityTypeDropdown = $('#Activity_Type');
        // Remove existing options (if any)
        activityTypeDropdown.empty();
        // Add the new engineer option
        activityTypeDropdown.append(new Option(activityType, activityType, true, true));
        // Trigger change event to update Select2 dropdown
        activityTypeDropdown.trigger('change');
       

        // Use the mapped option value as needed
        console.log("Mapped activity type:", activityType);

        var examType = row.find(examTypeClass).text().trim();
        var examTypeOption;

        switch (examType) {
            case "Prometric Technical Exam":
                examTypeOption = "1";
                break;
            case "Prometric Sales Exam":
                examTypeOption = "2";
                break;
            case "Online Technical Exam":
                examTypeOption = "3";
                break;
            case "Online Sales Exam":
                examTypeOption = "4";
                break;
            default:
                examTypeOption = "";
        }
        var incentiveDetails = row.find(incentiveDetailsClass).text().trim();
        var optionDetails;
        switch (incentiveDetails) {
            case "Preferred - Complex (1 exam track) => P5000":
                optionDetails = "1";
                break;
            case "Preferred - Complex (2 or more exams track) => P10000":
                optionDetails = "2";
                break;
            case "Preferred - Simple (1 exam track) => P3000":
                optionDetails = "3";
                break;
            case "Preferred - Simple (2 or more exams track) => P5000":
                optionDetails = "4";
                break;
            case "Supplemental - Complex (1 exam track) => P2000":
                optionDetails = "5";
                break;
            case "Supplemental - Complex (2 or more exams track) => P3000":
                optionDetails = "6";
                break;
            case "Supplemental - Simple (1 exam track) => P500":
                optionDetails = "7";
                break;
            case "Supplemental - Simple (2 or more exams track) => P1000":
                optionDetails = "8";
                break;
            default:
                optionDetails = "";
        }
        var amount = row.find(amountClass).text().trim();
        if (amount === "0") {
            amount = "NA";
        }
        var productLine = row.find(productLineClass).text().trim();
        var title = row.find(titleClass).text().trim();
        var examCode = row.find(examCodeClass).text().trim();
        var score = row.find(scoreClass).text().trim();
        var scoreOption;
        switch (score) {
            case "Passed":
                scoreOption = "Passed";
                break;
            case "Failed":
                scoreOption = "Failed";
                break;
            default:
                scoreOption = "";
        }
        // Fetch the ar_takeStatus value
        var ar_takeStatus = $(this).data("ar-take-status");
        console.log("ar_takeStatus:", ar_takeStatus);

        // Determine the takesOption based on ar_takeStatus
        var takesOption;
        if (ar_takeStatus === 1) {
            takesOption = "1";
        } else if (ar_takeStatus === "nth") {
            takesOption = "nth";
        } else if (parseInt(ar_takeStatus) > 1) {
            takesOption = "2";
        } else {
            takesOption = "";
        }
        console.log("Mapped value:", takesOption);



        // Populate modal with the data
        $("#releaseStatus").val(releaseStatus);
        $("#modal_incentiveStatusDropdown").val(optionValue);
        $("#date").val(date);
        $("#engineers_modal_two").val(engineer);
        $("#Activity_Type").val(activityType);
        $("#modal_examTypeDropdown").val(examTypeOption);
        $("#modal_incentiveDetailsDropdown").val(optionDetails);
        $("#modal_amount").val(amount);
        $("#productLine").val(productLine);
        $("#modal_title").val(title);
        $("#modal_examCode").val(examCode);
        $("#modal_scoreDropdown").val(scoreOption);
        $("#modal_takeStatusDropdown").val(takesOption);
        console.log("Dropdown value:", $("#takeStatusDropdown").val());
        $("#Activity_details").val(ar_activityName);
        $('#exampleModal').modal('show');
    });
});

document.addEventListener("DOMContentLoaded", function () {
    // Disable form elements
    var formElements = document.querySelectorAll('#editform input, #editform select, #editform textarea');
    formElements.forEach(function (element) {
        element.setAttribute('disabled', true);
    });

    // Enable the form on "Edit" button click
    var editCertModal = document.getElementById('editCert');
    if (editCertModal) {
        editCertModal.addEventListener('click', function () {
            var isEditMode = editCertModal.textContent.trim().toLowerCase() === 'edit';

            if (isEditMode) {
                // Enable form elements for editing
                formElements.forEach(function (element) {
                    element.removeAttribute('disabled');
                });
                editCertModal.textContent = 'Save'; // Change button text to "Save"
            } else {
                // Save functionality here
                // You can put your save logic here
                // After saving, you can disable form elements and change button text back to "Edit"
                formElements.forEach(function (element) {
                    element.setAttribute('disabled', true);
                });
                editCertModal.textContent = 'Edit'; // Change button text back to "Edit"
            }
        });
    }
    var modalElement = document.getElementById('editform'); // Replace 'editform' with the actual ID of your modal
    var closeButn = document.getElementById('closeButtn');
    if (modalElement && closeButn) {
        // Detect clicks outside the modal
        document.body.addEventListener('click', function (event) {
            // Exclude clicks on elements with the class select2-selection__choice__remove
            if (!modalElement.contains(event.target) && event.target !== closeButn && !event.target.closest('.select2-selection__choice__remove')) {
                formElements.forEach(function (element) {
                    element.setAttribute('disabled', true);
                });
                editCertModal.removeAttribute('disabled');
                editCertModal.textContent = 'Edit';
            }
        });

        closeButn.addEventListener('click', function () {
            formElements.forEach(function (element) {
                element.setAttribute('disabled', true);
            });
            editCertModal.removeAttribute('disabled');
            editCertModal.textContent = 'Edit';
        });
    }
});



///////////////////Select Engineers//////////////////////////////////
$(document).ready(function () {
    $('#exampleModal').on('shown.bs.modal', function () {
        $('#engineers').select2({
            width: '80%',
            dropdownParent: $('#exampleModal .modal-content'),
            dropdownCssClass: 'custom-select2-dropdown',
            multiple: true,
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
                        results: $.map(data, function (item) { 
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
});
