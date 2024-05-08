  
  // Trigger the modal when the button is clicked
$('#quick_add_activitybtn').on('click', openModal);
   
   // Function to open the modal and generate ASA number
   function openModal() {
    var referenceNumberField = $('#ref_no');

    // Call the function to generate the ASA number
    var asaNumber = generateASAnumber();

    // Populate the reference number field
    referenceNumberField.val(asaNumber);

    // // Display the modal
    // $('#add_quick_activity').modal('show');
}

function generateASAnumber() {
    var currentDate = new Date();
    var formattedDate = currentDate.toISOString().slice(0, 10).replace(/-/g, '');

    // Generate random 6-digit number
    var randomNumber = String(Math.floor(Math.random() * 99999)).padStart(6, '0');

    // Combine date and random number to create the ASA number
    var asaNumber = formattedDate + '-' + randomNumber;

    return asaNumber;
}

$(document).ready(function () {
  $('#engineer').select2({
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

$(document).ready(function () {
  $('#prod_engineers').select2({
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

    // Activity Details send copy to managers/supervisors
    $(document).ready(function() {
      // Static data
      var staticData = [
          "Edward Raymond Recinto",
          "Gary Del Castillo",
          "Justin Rivera",
          "Louie Ladio",
          "Maybel Estipular",
          "Sonnie Calimutan"
      ];
      // Initialize Select2 with static data
      $('#send_copy_to').select2({
          data: staticData,
          width: '100%',
          multiple: true,
          tags: true,
      });
  });

// Activity Summary Report containing Time 

$(document).ready(function () {
  // Initialize Select2 for the engineers dropdown
  $('.get_time').select2({
      width: '100%',
      multiple: false,
      // minimumInputLength: 1, // Minimum characters to start searching
      tags: false, // Allow custom values not available in the dropdown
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
            return {
                results: response.data
            };
        }
      },

  });
});




///////////////////////--Show/Hides Forms--//////////////////////////////////////////////


$(document).ready(function () {
  // Default hide
  hideAllElements();

    ///////////////////////// --  Support Services -- //////////////////////

    $(".act_dropdrown").change(function () {
      var report = $("#reportDropdown").val();
      var status = $("#statusDropdown").val();
  
      if (report === "1") {
        if (status === "1") {
          showForms(["act_details", "contract_details"]);
  
        } else if (status === "2"  || status === "4"   || status === "5" ) {
          showForms(["act_details", "contract_details", "act_summary_report", "MultiParticipant", "customer_req",
            "act_done", "agreements", "act_plan_recommendation", "attachment"]);
        }
      }
    });

      // /////////////////////// --  iSupport Services and Client Calls -- //////////////////////

  $(".act_dropdrown").change(function () {
    var report = $("#reportDropdown").val();
    var status = $("#statusDropdown").val();


    if (report === "2" || report === "3"  ) {
      if (status === "1") {
        showForms(["act_form", "contract_details", "act_summary_report"]);

      } else if (status === "2" || status === "4"   || status === "5" ) {
        showForms(["act_form", "contract_details", "act_summary_report", "MultiParticipant",
          "customer_req", "act_done", "agreements", "act_plan_recommendation", "attachment"]);
      }
    }
  });

       // /////////////////////// --  Internal Enablement -- //////////////////////

       $(".act_dropdrown").change(function () {
        var report = $("#reportDropdown").val();
        var status = $("#statusDropdown").val();
    
        if (report === "4") {
          if (status === "1") {
            showForms(["act_form","act_summary_report"]);
    
          } else if (status === "2" || status === "4"   || status === "5" ) {
            showForms(["act_form","act_summary_report", "MultiParticipant",
              "customer_req", "act_done", "agreements", "act_plan_recommendation", "attachment"]);
          }
        }
      });

       ///////////////////////// --  Partner Enablement/Recruitment || Supporting Activity -- //////////////////////

  $(".act_dropdrown").change(function () {
    var report = $("#reportDropdown").val();
    var status = $("#statusDropdown").val();

    if (report === "5"  || report === "6") {
      if (status === "1") {
        showForms(["act_form","contract_details","act_summary_report"]);

      } else if (status === "2" || status === "4"   || status === "5" ) {
        showForms(["act_form", "contract_details", "act_summary_report", "MultiParticipant",
          "customer_req", "act_done", "agreements", "act_plan_recommendation", "attachment"]);
      }
    }
  });

         ///////////////////////// --  Skills Development -- //////////////////////

  $(".act_dropdrown").change(function () {
    var report = $("#reportDropdown").val();
    // var status = $("#statusDropdown").val();

    var timeexpected = document.getElementById('time_expected');
    var timereported = document.getElementById('time_reported');
    var timeexited = document.getElementById('time_exited');
    var Venue = document.getElementById('venue');

   
      if (report === "Skills Development") {

        timeexpected.disabled = true;
        timereported.disabled = true;
        timeexited.disabled = true;
        Venue.disabled = true;

        showForms(["act_form","act_summary_report","attachment"]);

      } 
    
  });

    /////////////////////////////////// Others /////////////////////////////////////////////
$(".act_dropdrown").change(function () {
  var report = $("#reportDropdown").val();
  // var status = $("#statusDropdown").val();

  var timeexpected = document.getElementById('time_expected');
  var timereported = document.getElementById('time_reported');
  var timeexited = document.getElementById('time_exited');
  var Venue = document.getElementById('venue');
 
    if (report === "Others") {

      timeexpected.disabled = true;
      timereported.disabled = true;
      timeexited.disabled = true;
      Venue.disabled = false;

      showForms(["act_form","act_summary_report","attachment"]);

    } 
  
});

});

function hideAllElements() {
  $("#act_form, #act_details, #contract_details, #act_summary_report, #MultiParticipant, #customer_req, #act_done, #agreements, #act_plan_recommendation, #attachment").hide();
}

function showForms(formIds) {
  hideAllElements();  // First, hide all elements
  formIds.forEach(function (formId) {
    $("#" + formId).show();  // Show the specified forms
  });
}


///////////////////////--Enable/Disabled Project Type/Name--//////////////////////////////////////////////

document.getElementById('reportDropdown').addEventListener('change', function () {
  var reportValue = this.value;
  var projTypeDropdown = document.getElementById('projtype_button');
  var projectNameDropdown = document.getElementById('myDropdown');

  // Check if the selected report is 'iSupport Services'
  if (reportValue === '2') {
    // Enable the other two buttons
    projTypeDropdown.disabled = false;
    projectNameDropdown.disabled = false;
    

  } else {
    // Disable the other two buttons
    projTypeDropdown.disabled = true;
    projectNameDropdown.disabled = true;
  
  }
});

///////////////////////--Connect Project Type Button to Project Name--//////////////////////////////////////////////

// $(document).ready(function () {

//   // Event handler for project type dropdown
//   $('#projtype_button').on('change', '#projtype_button', function () {
//     var projectType = $(this).val(); // Use .val() to get the selected value

//     // Immediately update and show the project names dropdown
//     updateProjectNames(projectType);

//     // Hide the project names dropdown (if needed)
//     $('.proj_list_dropdown').hide();
//   });

//   // Hide dropdown on outside click
//   $(document).on('mousedown', function (e) {
//     // Check if the clicked element is not within the project type dropdown or the project names dropdown
//     if (!$(e.target).closest('.proj_type_dropdown').length && !$(e.target).closest('.proj_list_dropdown').length) {
//       $('.proj_list_dropdown').hide();
//     }
//   });

//   function updateProjectNames(projectType) {
//     // Clear existing options
//     $('.proj_list_dropdown').empty();

//     // Fetch project data dynamically using AJAX
//     $.ajax({
//       url: '/tab-activity/create-activity/getProjectName', // Replace with your Laravel route
//       method: 'GET',
//       data: { projectType: projectType },
//       success: function (response) {
//         // Append new options based on the fetched project data
//         $.each(response, function (index, project) {
//           $('.proj_list_dropdown').append('<li><a class="dropdown-item" href="#">' + project.proj_name + '</a></li>');
//         });
//       },
//       error: function (error) {
//         console.error('Error fetching project data:', error);
//       }
//     });
//   }

// });

$(document).ready(function () {
  $('#projtype_button').change(function () {

    $('#myDropdown').select2({
      width: '100%',
  });

      var projectType = $(this).val();
      var projecttypenumber = 0;

      if (projectType === "1") {
          projecttypenumber = 1;
      } else if (projectType === "2") {
          projecttypenumber = 2;
      }

      if (projecttypenumber !== '') {
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });

          $.ajax({
              url: '/tab-activity/create-activity/getProjectName',
              type: 'GET',
              data: {
                  projecttypenumber: projecttypenumber
              },
              success: function (response) {
                  // Clear existing options
                  $('#myDropdown').empty();
                  // Append new options
                  $.each(response, function (index, value) {
                      $('#myDropdown').append('<option value="' + value.id + '">' + value.proj_name + '</option>');
                  });
                  // Enable the dropdown
                  $('#myDropdown').prop('disabled', false);
              },
              error: function (xhr) {
                  console.log(xhr.responseText);
              }
          });

      } else {
          // If no project type selected, disable and empty the second dropdown
          $('#myDropdown').prop('disabled', true).empty();
      }
  });
});

////////////////////////--Dynamic Display of Data in Proj Name Button--/////////////////////////////////

// $(document).ready(function () {
//   // Initialize Select2 for the project name dropdown
//   $('#myDropdown').select2({});

//   // Event handler for project type dropdown
//   $('.proj_type_dropdown').on('change', '#projtype_button', function () {
//     var projectType = $(this).val();

//     // Immediately update project names dropdown
//     updateProjectNames(projectType);
//   });

//   function updateProjectNames(projectType) {
//     // Clear existing options
//     $('#myDropdown').empty();

//     // Fetch project data dynamically using AJAX
//     $.ajax({
//       url: '/tab-activity/create-activity/getProjectName', 
//       method: 'GET',
//       data: { projectType: projectType },
//       success: function (response) {
//         // Append new options based on the fetched project data
//         $.each(response, function (index, project) {
//           $('#myDropdown').append(new Option(project.proj_name, project.id, false, false));
//         });

//         // Trigger Select2 to update the UI
//         $('#myDropdown').trigger('change');
//       },
//       error: function (error) {
//         console.error('Error fetching project data:', error);
//       }
//     });
//   }
// });

////////////////////////// Participants and Positions Cloning //////////////////////////////////

$(document).ready(function () {
  // Add new participant and position field
  $(".card-body").on("click", ".add-field", function () {
    var newFields = $(".cloned-fields:first").clone();

    // Show both "Add" and "Remove" buttons in the new clone
    newFields.find('.add-field, .remove-field').show();

    // Append the clones to their respective containers
    $(this).closest('.cloned-fields').after(newFields);
  });

  // Remove participant and position field
  $(".card-body").on("click", ".remove-field", function () {
    $(this).closest('.cloned-fields').remove();
  });

  // Initially hide the "Remove" button in the template
  $(".cloned-fields:first .remove-field").hide();
});


////////////////////////// Action Plan / Recommendation Cloning//////////////////////////////////

$(document).ready(function () {
  // Add new participant and position field
  $(".card-body").on("click", ".add-field", function () {
    var clonefields = $(".cloned-action-plan-recommendation:first").clone();

    // Show both "Add" and "Remove" buttons in the new clone
    clonefields .find('.add-field, .remove-field').show();

    // Append the clones to their respective containers
    $(this).closest('.cloned-action-plan-recommendation').after(clonefields );
  });

  // Remove participant and position field
  $(".card-body").on("click", ".remove-field", function () {
    $(this).closest('.cloned-action-plan-recommendation').remove();
  });

  // Initially hide the "Remove" button in the template
  $(".cloned-action-plan-recommendation:first .remove-field").hide();
});



$(document).ready(function () {
  $('#product_line_select').select2({
      width: '100%',
      multiple: true,
      ajax: {
          url: '/tab-experience-center/productLine/getProductline',
          dataType: 'json',
          delay: 250,
          data: function (params) {
              return {
                  term: params.term
              };
          },
          processResults: function (response) {
              if (Array.isArray(response.data)) {
                  return {
                      results: response.data.map(function (getProductline) {
                          return {
                              id: getProductline.flex_value_id,
                              text: getProductline.description,
                              code: getProductline.flex_value // Store the product code in a 'code' attribute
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

  // Event listener for changes in the selected product lines
  $('#product_line_select').on('select2:select', function (e) {
      updateProductCode();
      updateProductCodeAuto();
  });

  $('#product_line_select').on('change', function() {
    updateProductLine();
    updateProductCodeAuto();
});

//automatic productCode application
function updateProductCodeAuto() {
  var selectedProductLines = $('#product_line_select').select2('data');
  var productCodes = selectedProductLines.map(function(productLine) {
      return productLine.code; // Extract the product code from the 'code' attribute
  }).join('; ');
  
  // Update the value of the 'prod_code' input field with the product codes of the selected product lines
  $('#prod_code').val(productCodes);
}

//for passing data of productline and productCode
function updateProductLine() {
  var selectedProductLines = $('#product_line_select').select2('data');
  var productLineDescriptions = selectedProductLines.map(function(productLine) {
      return productLine.text; // Retrieve the description instead of the value
  }).join(', ');
  $('#product_line_input').val(productLineDescriptions);
}

  function updateProductCode() {
      var selectedProductLines = $('#product_line_select').select2('data');
      var productCodes = selectedProductLines.map(function(productLine) {
          return productLine.code; // Extract the product code from the 'code' attribute
      }).join(', ');
      
      // Update the value of the 'prod_code' input field with the product codes of the selected product lines
      $('#prod_code_input').val(productCodes);

  }
});

/////////////////////////////////// Activity Type ////////////////////////////////////

$(document).ready(function() {
  $('#reportDropdown').change(function() {
          var category = $(this).val();
          console.log(category);

          $('#Activity_Type_Create').select2({
            width: '60%',
            ajax: {
                url: `/getActivityTypes/${encodeURIComponent(category)}`,
                dataType: 'json',
                processResults: function (data) {
                    return {
                        results: $.map(data, function (activityType) {
                            return {
                                id: activityType,
                                text: activityType
                            };
                        })
                    };
                }
            }
        });
      
  });
});

/////////////////////////////////// Program ////////////////////////////////////

$(document).ready(function() {
  $('#reportDropdown').change(function() {
          var category = $(this).val();
          console.log(category);

          $('#Program_Create').select2({
            width: '60%',
            ajax: {
                url: `/getProgram/${encodeURIComponent(category)}`,
                dataType: 'json',
                processResults: function (data) {
                    return {
                        results: $.map(data, function (activityType) {
                            return {
                                id: activityType,
                                text: activityType
                            };
                        })
                    };
                }
            }
        });
      
  });
});


document.getElementById('updateForm').addEventListener('submit', function(event) {
  // Prevent the form from submitting
  event.preventDefault();
  
  // Reset previous indicators
  resetIndicators();
  
  // Check if the activity input field is visible and required
  var activityInput = document.getElementById('activityinput');
  if (activityInput && activityInput.offsetParent !== null && activityInput.value.trim() === '') {
      // If the field is visible and empty, show an error message
      alert('Please fill out the activity field.');
      // Add indicator
      addIndicator(activityInput);
      // Scroll to the location of the indicator error
      scrollToElement(activityInput);
      return; // Prevent form submission
  }
  
  // Check if Product Engineers Only field is filled out
  var prodEngineersSelect = document.getElementById('prod_engineers');
  if (prodEngineersSelect  && prodEngineersSelect.offsetParent !== null && prodEngineersSelect.value.length === 0) {
    alert('Please select at least one product engineer.');
    addIndicator(prodEngineersSelect);
    // Scroll to the location of the indicator error
    scrollToElement(prodEngineersSelect);
    return;
  }
  
  // Check if Copy to field is filled out
  var sendCopyToSelect = document.getElementById('send_copy_to');
  if (sendCopyToSelect && sendCopyToSelect.offsetParent !== null && sendCopyToSelect.value.length === 0) {
      alert('Please select at least one recipient for copy.');
      // Add indicator
      addIndicator(sendCopyToSelect);
      // Scroll to the location of the indicator error
      scrollToElement(sendCopyToSelect);
      return;
  }
  
  // Check if Resellers field is filled out
  var resellersInput = document.getElementById('resellers');
  if (resellersInput && resellersInput.offsetParent !== null && resellersInput.value.trim() === '') {
      alert('Please fill out the Resellers field.');
      // Add indicator
      addIndicator(resellersInput);
      // Scroll to the location of the indicator error
      scrollToElement(resellersInput);
      return;
  }
  
  // Check if Resellers Contact # field is filled out
  var resellersContactInput = document.getElementById('resellersContact');
  if (resellersContactInput && resellersContactInput.offsetParent !== null && resellersContactInput.value.trim() === '') {
      alert('Please fill out the Resellers Contact # field.');
      // Add indicator
      addIndicator(resellersContactInput);
      // Scroll to the location of the indicator error
      scrollToElement(resellersContactInput);
      return;
  }
  
  // Check if Resellers Email field is filled out
  var resellersEmailInput = document.getElementById('resellersEmail');
  if (resellersEmailInput && resellersEmailInput.offsetParent !== null && resellersEmailInput.value.trim() === '') {
      alert('Please fill out the Resellers Email field.');
      // Add indicator
      addIndicator(resellersEmailInput);
      // Scroll to the location of the indicator error
      scrollToElement(resellersEmailInput);
      return;
  }
  
  // If all fields pass validation, allow form submission
  this.submit();
});

function scrollToElement(element) {
  // Calculate the offset of the element relative to the viewport
  var elementRect = element.getBoundingClientRect();
  var absoluteElementTop = elementRect.top + window.pageYOffset;
  
  // Calculate the amount of scrolling needed to bring the element into view
  var middle = absoluteElementTop - (window.innerHeight / 2);
  
  // Scroll to the calculated position with smooth animation
  window.scrollTo({
    top: middle,
    behavior: 'smooth'
  });
}



// Function to add the indicator to the input element
function addIndicator(inputElement) {
  // Add red border, padding, and glow effect to the input field
  inputElement.style.border = '1px solid red';
  inputElement.style.padding = '4px'; // Adjust the padding as needed
  inputElement.style.boxShadow = '0 0 2px red'; // Glow effect, adjust as needed
  
  // Check if the input element is a select element
  if (inputElement.tagName.toLowerCase() === 'select') {
    // Add red border, padding, and glow effect to the select element
    inputElement.style.border = '1px solid red'; // Example border color for select
    inputElement.style.padding = '6px'; // Example padding for select
    inputElement.style.boxShadow = '0 0 2px red'; // Example glow effect for select
    
    // Add styles to the Select2 dropdown
    var select2Container = $(inputElement).siblings('.select2-container');
    select2Container.find('.select2-selection').css({
      'border': '1px solid red', // Example border color for Select2 dropdown
      'padding': '6px', // Example padding for Select2 dropdown
      'box-shadow': '0 0 2px red' // Example glow effect for Select2 dropdown
    });
  }
}

// Function to remove the indicator from the input element
// Function to remove the indicator from the input element
function removeIndicator(inputElement) {
  // Remove the border, padding, and glow effect from the input field
  inputElement.style.border = '';
  inputElement.style.padding = '';
  inputElement.style.boxShadow = '';
  
  // Check if the input element is a select element
  if (inputElement.tagName.toLowerCase() === 'select') {
    // Remove the border, padding, and glow effect from the select element
    inputElement.style.border = ''; // Reset border
    inputElement.style.padding = ''; // Reset padding
    inputElement.style.boxShadow = ''; // Reset glow effect
    
    // Remove styles from the Select2 dropdown
    var select2Container = $(inputElement).siblings('.select2-container');
    select2Container.find('.select2-selection').css({
      'border': '', // Reset border
      'padding': '', // Reset padding
      'box-shadow': '' // Reset glow effect
    });
  }
}
$('#prod_engineers, #send_copy_to').on('select2:select select2:unselect', function() {
  var selectedOptions = $(this).val();
  if (selectedOptions !== null && selectedOptions.length > 0) {
    // If options are selected, remove the indicator
    removeIndicator(this);
  } else {
    // If no options are selected, add the indicator
    addIndicator(this);
  }
});


// Get all form inputs (including Select2 elements)
var formInputs = document.querySelectorAll('input, select');

// Iterate over each input element
formInputs.forEach(function(input) {

    // For regular input elements, listen for the input event
    input.addEventListener('input', function() {
      // Check if the value is not empty
      if (input.value.trim() !== '') {
        // If the field is not empty, remove the indicator
        removeIndicator(input);
      }
    });
  
});

// Function to reset all indicators
function resetIndicators() {
  var inputs = document.querySelectorAll('input, select');
  inputs.forEach(function(input) {
      input.style.border = '';
  });
}
