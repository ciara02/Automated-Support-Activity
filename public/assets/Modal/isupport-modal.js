function disableInputs() {
    
    // Disable text fields and dropdowns in modal body
    $('#projectSignOffModal .modal-body input[type="text"], #projectSignOffModal .modal-body input[type="button"], #projectSignOffModal .modal-body textarea, #projectSignOffModal .modal-body input[type="file"], #projectSignOffModal .modal-body input[type="date"], #projectSignOffModal .modal-body select').prop('disabled', true);
    }

function enableInputs() {
    // Enable text fields and dropdowns in modal body
    $('#projectSignOffModal .modal-body input[type="text"], #projectSignOffModal .modal-body input[type="button"], #projectSignOffModal .modal-body textarea, #projectSignOffModal .modal-body input[type="file"], #projectSignOffModal .modal-body input[type="date"], #projectSignOffModal .modal-body select').not('#project_title, #projectSignOffModal .modal-body #approverContainer input, #projectSignOffModal .modal-body input[type="file"] ').prop('disabled', false);
}

function hideButtons(){
 $('#editBtn, #approvalBtn, #submitBtn').hide();
}

function showButtons() {
    $('#editBtn, #approvalBtn').show();
}

$(document).ready(function() {
    $('#implementation-datatable tbody').on('click', 'tr', function() {
        // Show the modal and disable inputs (assuming disableInputs function is defined)
        $('#projectSignOffModal').modal('show');
        disableInputs();
        hideButtons();
        $('#editBtn, #created_byContainer, #date_container, .statusforApproval').show();
        // Get the status value from the clicked row's 15th cell (index 14)
        var status = $(this).find('td:eq(14)').text().trim();
        
        
        // Update the status text
        $('#statusText').text(status);
        
        
        // Remove previous classes and add the appropriate class based on status
        $('#statusVal').removeClass().addClass('status');

        switch (status) {
            case 'Draft':
                $('#statusVal').addClass('pending-status');
                showButtons();
                break;
            case 'For Approval':
                $('#statusVal').addClass('forApproval-status');
                showButtons();
                $('#approvalBtn').hide();
                break;
            case 'Approved':
                $('#statusVal').addClass('approved-status');
                hideButtons();
                break;
            case 'Disapproved':
                $('#statusVal').addClass('rejected-status');
                hideButtons();
                break;
            default:
                // Handle other statuses or do nothing
        }
        

        var data = $(this).data('created')
        var createdBy = data;
        $("#created_by").val(createdBy);
        
        // Fetch the date created value
        var date_CreatedVal = $(this).find('td:eq(0)').text().trim();
        // Update the value attribute of the date input
        $('#date_Created').val(date_CreatedVal);

        //Fetch Project Title      
        var project_Title = $(this).find('td:eq(1)').text().trim();
        $('#project_title').val(project_Title);

         //Reseller
        var reseller = $(this).find('td:eq(10)').text().trim();
        $('#reseller').val(reseller);

        //EndUser
        var endUser = $(this).find('td:eq(11)').text().trim();
        $('#endUser_input').val(endUser);

        var deliverables = $(this).data('deliverables')
        var deliverables = deliverables;
        $("#DeliverablesTextarea").val(deliverables);

        var project_id = $(this).data('project-id');
        $("#project-id").val(project_id);

////////////////////For Attachment//////////////////////////////
        $("#projectSignoffAttachment").empty();

        var attachmentSignOff = $(this).data('attachment')
        var attachmentParts = attachmentSignOff.split('.');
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
        $('#projectSignoffAttachment').append(attachmentText);
        // Append the download link to #fetchFile
        $('#projectSignoffAttachment').append(downloadLink);

        // Create a span element for the attachment name
        var attachmentSpan = document.createElement("span");
        attachmentSpan.textContent = attachmentName + "." + fileType;

        // Apply CSS styles to the attachment span
        attachmentSpan.style.display = "inline-block"; // Make it behave like a block element
        attachmentSpan.style.maxWidth = "300px" // Allow the name to wrap onto the next line
        attachmentSpan.style.verticalAlign = "middle"; // Align vertically to the middle
        attachmentSpan.style.fontSize = "inherit"; // Inherit font size from parent (same size as image)


        // Append the attachment name to #fetchFile
        $('#projectSignoffAttachment').append(attachmentSpan);
        } else {
            // Set link text for other file types
            emptyAttachmentText.textContent = "Attachment: ";
            $('#projectSignoffAttachment').append(emptyAttachmentText);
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

    // Function to handle adding an action plan
    function addActionPlan() {
        // Create HTML for a new action plan
        var inputHTML = '<div class="col-md-12 d-flex align-items-center gap-2 mt-3 mb-3 actionPlan">\
                            <input type="text" class="form-control" placeholder="Company">\
                            <input type="text" class="form-control" placeholder="Name">\
                            <input type="text" class="form-control" placeholder="Position">\
                            <input type="text" class="form-control" placeholder="Email Address">\
                            <button type="button" class="btn btn-info add-button">Add</button>\
                            <button type="button" class="btn btn-danger remove-button">Remove</button>\
                        </div>';
        
        // Append the new action plan to the container
        $("#approverContainer").append(inputHTML);
    }

    // Function to handle removing an action plan
    function removeActionPlan() {
        // Check if there is only one action plan input group left
        if ($('.actionPlan').length > 1) {
            // Remove the parent container of the clicked "Remove" button
            $(this).closest('.actionPlan').remove();
        } else {
            // Notify the user that at least one action plan is required
            alert('At least one action plan is required.');
        }
    }
    // Click event handling for table rows
    $('#implementation-datatable tbody').on('click', 'tr', function() {
        var project_id = $(this).data('project-id');
        console.log('Project Id:' + project_id);
        // AJAX request to fetch approvers' names
        $.ajax({
            url: '/tab-isupport-service/getapproversName',
            method: 'POST',
            data: {
                proj_id: project_id
            },
            success: function(response) {
                console.log('Success', response);
                // Empty the container first
                $("#approverContainer").empty();
                // Check if response is empty or has default values
                if (response.length === 0 || (response.length === 1 && response[0].company.length === 0 && response[0].name.length === 0 && response[0].position.length === 0)) {
                    // If response is empty or has default values, display the default HTML structure
                    var defaultActionHTML = '<div class="col-md-12 d-flex align-items-center gap-2 mt-3 mb-3">\
                        <input type="text" class="form-control" placeholder="Company" disabled value="" >\
                        <input type="text" class="form-control" placeholder="Name" disabled value="" >\
                        <input type="text" class="form-control" placeholder="Position" disabled value="" >\
                        <input type="text" class="form-control" placeholder="Email Address" disabled value="" >\
                        <p id="statusforApproval" class="form-control statusforApproval mt-3" disabled value="" ></p>\
                        <button type="button" class="btn btn-info add-button" disabled >Add</button> \
                        <button type="button" class="btn btn-danger remove-button" disabled >Remove</button> \
                        </div>';
                    // Append default HTML to the container
                    $("#approverContainer").append(defaultActionHTML);
                } else {
                    // Loop through the response data to populate input fields
                    response.forEach(function(projectSignoff) {
                        if (projectSignoff.company && projectSignoff.name && projectSignoff.position && projectSignoff.email_address && projectSignoff.statusforApproval) {
                            // Populate input fields for projectSignoff
                            projectSignoff.company.forEach(function(company, index) {
                                var name = projectSignoff.name[index] || 'N/A';
                                var position = projectSignoff.position[index] || 'N/A';
                                var email_address = projectSignoff.email_address[index] || 'N/A';
                                var statusforApproval = projectSignoff.statusforApproval[index] || 'N/A';
    
                                var inputHTML = '<div class="col-md-12 d-flex align-items-center gap-2 mt-3 mb-3 actionPlan">\
                            <input id="company_Input_' + index + '" type="text" class="form-control"  placeholder="Company" value="' + company + '" disabled>\
                            <input id="name_Input_' + index + '" type="text" class="form-control"  placeholder="Name" value="' + name + '" disabled>\
                            <input id="position_Input_' + index + '" type="text" class="form-control" placeholder="Position" value="' + position + '" disabled>\
                            <input id="email_Input_' + index + '" type="text" class="form-control"  placeholder="Email Address" value="' + email_address + '" disabled>\
                            <p class="form-control statusforApproval mt-3" >' + statusforApproval + '</p>\
                            <button type="button" class="btn btn-info add-button" disabled>Add</button> \
                            <button type="button" class="btn btn-danger remove-button" disabled>Remove</button> \
                            </div>';
                                // Assign background color based on statusforApproval
                                switch (statusforApproval) {
                                    case "PENDING":
                                        inputHTML = inputHTML.replace('class="form-control statusforApproval mt-3"', 'class="form-control statusforApproval mt-3" style="background-color: rgba(225, 146, 20, 0.5);"');
                                        break;
                                    case "FOR APPROVAL":
                                       inputHTML = inputHTML.replace('class="form-control statusforApproval mt-3"', 'class="form-control statusforApproval mt-3" style="background-color: #00bae865;"');
                                        break;
                                    case "APPROVED":
                                        inputHTML = inputHTML.replace('class="form-control statusforApproval mt-3"', 'class="form-control statusforApproval mt-3" style="background-color: rgb(0, 131, 0, 0.5);"');
                                        break;
                                    case "DISAPPROVED":
                                        inputHTML = inputHTML.replace('class="form-control statusforApproval mt-3"', 'class="form-control statusforApproval mt-3" style="background-color: rgb(255, 0, 0, 0.5);"');
                                        break;
                                    default:
                                        // Default background color or no change
                                        break;
                                }

                                // Append it to the container
                                $("#approverContainer").append(inputHTML);
                            });
                        } 
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', xhr.responseText);
                alert('Error occurred: ' + error);
            }
        });
    });   

    // Click event handling for adding an action plan
    $(document).on('click', '.add-button', addActionPlan);

    // Click event handling for removing an action plan
    $(document).on('click', '.remove-button', removeActionPlan);
}); 

$(document).ready(function() {

    // Event handler for the 'click' event of the "Edit" button
    $('#editBtn').click(function() {
        console.log('Edit button clicked!');
        hideButtons();
        $('#submitBtn').show();
        enableInputs();
        $('#created_byContainer, #date_container, .statusforApproval').hide();
     
    });
});


$(document).ready(function() {
    // Function to reload the page with preserved search value
    function reloadPage(searchValue) {
        // Reload the page with the search value preserved as a query parameter
        window.location.href = window.location.pathname + '?search=' + encodeURIComponent(searchValue);
    }

    $('#projectSignoffUpdate').submit(function(event) {
        // Prevent default form submission
        event.preventDefault();
        
        // Get current form data
        var currentFormData = $(this).serialize();
    
        // Get the initial form data
        var initialFormData = $(this).data('initialFormData');
    
        console.log("Initial form data:", initialFormData);
        console.log("Current form data:", currentFormData);
    
        // Check if there are changes in form data
        if (initialFormData === currentFormData) {
            // If there are no changes, show a message and return without submitting the form
            alert('There are no changes to save.');
            return; // Exit function
        }
    
        // Send AJAX request
        $.ajax({
            url: $(this).attr('action'),
            type: $(this).attr('method'),
            data: currentFormData,
            success: function(response) {
                // If the update is successful, show a success message
                if (response.message === 'Project sign-off updated successfully') {
                    alert(response.message);
                    // Close the modal
                    $('#projectSignOffModal').modal('hide');
                    // Get the current search value
                    var searchValue = $('#implementation-datatable_filter input').val();
                    // Reload the page with preserved search value
                    reloadPage(searchValue);
                } else if (response.message === 'No changes were made') {
                    // If no changes were made, show a message but don't reload the page
                    alert(response.message);
                    // Close the modal
                    $('#projectSignOffModal').modal('hide');
                }
            },
            error: function(xhr, status, error) {
                // If there is an error, show an error message
                var errorMessage = xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'An error occurred.';
                alert(errorMessage);
            }
        });
    });
    
    // Store initial form data as data attribute
    $('#projectSignoffUpdate').data('initialFormData', $('#projectSignoffUpdate').serialize());
});
