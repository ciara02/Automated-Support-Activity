  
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


// Activity Details containing TPS Engineers
$(document).ready(function () {
  // Initialize Select2 for the engineers dropdown
  $('#engineers').select2({
      width: '100%',
      multiple: true,
      // minimumInputLength: 1, // Minimum characters to start searching
      tags: true, // Allow custom values not available in the dropdown
      ajax: {
          url: '/tab-activity/create-activity/getEngineers',
          dataType: 'json',
          delay: 250, // Delay in milliseconds before making the request
          data: function (params) {
              return {
                  term: params.term, // Pass the search term to the server
              };
          },
          processResults: function (data) {
              return {
                  results: $.map(data.data, function (item) {
                      return {
                          id: item,
                          text: item
                      };
                  })
              };
          }
      },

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
      multiple: true,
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
          processResults: function (data) {
              return {
                  results: $.map(data.data, function (item) {
                      return {
                          id: item,
                          text: item
                      };
                  })
              };
          }
      },

  });
});


$(document).ready(function () {
  ///////////////////////--Show Data in Activity Report Dashboard--//////////////////////////////////////////////
  $('#datatable1').DataTable({
	dom: 'Bfrtip',
        	buttons: [{
                    text: '<span>Excel</span>',
                    extend: 'excel',
                    className: 'link-excel btn btn-success'
                },

        	],
          responsive: true,
          deferRender: true,
          scrollX: true,
          scrollCollapse: true,
          fixedColumns: true,

    "columns": [

      { "data": "engr.ar_activityDate", "defaultContent": "" },
      { "data": "engr.ar_refNo", "defaultContent": "" },
      { "data": "engr_name" },
      { "data": "timeFrom.key_time", "defaultContent": "" },
      { "data": "timeTo.key_time", "defaultContent": "" },
      { "data": "category.report_name", "defaultContent": "" },
      { "data": "activitytype.type_name", "defaultContent": "" },
      { "data": "prod_line.ProductLine", "defaultContent": "" },
      { "data": "engr.ar_activity", "defaultContent": "" },
      { "data": "engr.ar_resellers", "defaultContent": "" },
      { "data": "engr.ar_venue", "defaultContent": "" },
      { "data": "statustype.status_name", "defaultContent": "" },
    ]
  });

	//Highlight clicked row
	$('#datatable1 td').on('click', function() {
            
		// Remove previous highlight class
		$(this).closest('table').find('tr.highlight').removeClass('highlight');
		
		// add highlight to the parent tr of the clicked td
		$(this).parent('tr').addClass("highlight");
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
  
      if (report === "Support Request") {
        if (status === "pending") {
          showForms(["act_details", "contract_details"]);
  
        } else if (status === "cancelled"  || status === "creating"   || status === "completed" ) {
          showForms(["act_details", "contract_details", "act_summary_report", "MultiParticipant", "customer_req",
            "act_done", "agreements", "act_plan_recommendation", "attachment"]);
        }
      }
    });

      // /////////////////////// --  iSupport Services and Client Calls -- //////////////////////

  $(".act_dropdrown").change(function () {
    var report = $("#reportDropdown").val();
    var status = $("#statusDropdown").val();


    if (report === "iSupport Services" || report === "Client Calls"  ) {
      if (status === "pending") {
        showForms(["act_form", "contract_details", "act_summary_report"]);

      } else if (status === "cancelled" || status === "creating"   || status === "completed" ) {
        showForms(["act_form", "contract_details", "act_summary_report", "MultiParticipant",
          "customer_req", "act_done", "agreements", "act_plan_recommendation", "attachment"]);
      }
    }
  });

       // /////////////////////// --  Internal Enablement -- //////////////////////

       $(".act_dropdrown").change(function () {
        var report = $("#reportDropdown").val();
        var status = $("#statusDropdown").val();
    
        if (report === "Internal Enablement") {
          if (status === "pending") {
            showForms(["act_form","act_summary_report"]);
    
          } else if (status === "cancelled" || status === "creating"   || status === "completed" ) {
            showForms(["act_form","act_summary_report", "MultiParticipant",
              "customer_req", "act_done", "agreements", "act_plan_recommendation", "attachment"]);
          }
        }
      });

       ///////////////////////// --  Partner Enablement/Recruitment || Supporting Activity -- //////////////////////

  $(".act_dropdrown").change(function () {
    var report = $("#reportDropdown").val();
    var status = $("#statusDropdown").val();

    if (report === "Partner Enablement/Recruitment"  || report === "Supporting Activity") {
      if (status === "pending") {
        showForms(["act_form","contract_details","act_summary_report"]);

      } else if (status === "cancelled" || status === "creating"   || status === "completed" ) {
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
  if (reportValue === 'iSupport Services') {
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

$(document).ready(function () {

  // Event handler for project type dropdown
  $('.proj_type_dropdown').on('change', '#projtype_button', function () {
    var projectType = $(this).val(); // Use .val() to get the selected value

    // Immediately update and show the project names dropdown
    updateProjectNames(projectType);

    // Hide the project names dropdown (if needed)
    $('.proj_list_dropdown').hide();
  });

  // Hide dropdown on outside click
  $(document).on('mousedown', function (e) {
    // Check if the clicked element is not within the project type dropdown or the project names dropdown
    if (!$(e.target).closest('.proj_type_dropdown').length && !$(e.target).closest('.proj_list_dropdown').length) {
      $('.proj_list_dropdown').hide();
    }
  });

  function updateProjectNames(projectType) {
    // Clear existing options
    $('.proj_list_dropdown').empty();

    // Fetch project data dynamically using AJAX
    $.ajax({
      url: '/tab-activity/create-activity/getProjectName', // Replace with your Laravel route
      method: 'GET',
      data: { projectType: projectType },
      success: function (response) {
        // Append new options based on the fetched project data
        $.each(response, function (index, project) {
          $('.proj_list_dropdown').append('<li><a class="dropdown-item" href="#">' + project.proj_name + '</a></li>');
        });
      },
      error: function (error) {
        console.error('Error fetching project data:', error);
      }
    });
  }

});

////////////////////////--Dynamic Display of Data in Proj Name Button--/////////////////////////////////

$(document).ready(function () {
  // Initialize Select2 for the project name dropdown
  $('#myDropdown').select2({});

  // Event handler for project type dropdown
  $('.proj_type_dropdown').on('change', '#projtype_button', function () {
    var projectType = $(this).val();

    // Immediately update project names dropdown
    updateProjectNames(projectType);
  });

  function updateProjectNames(projectType) {
    // Clear existing options
    $('#myDropdown').empty();

    // Fetch project data dynamically using AJAX
    $.ajax({
      url: '/tab-activity/create-activity/getProjectName', 
      method: 'GET',
      data: { projectType: projectType },
      success: function (response) {
        // Append new options based on the fetched project data
        $.each(response, function (index, project) {
          $('#myDropdown').append(new Option(project.proj_name, project.id, false, false));
        });

        // Trigger Select2 to update the UI
        $('#myDropdown').trigger('change');
      },
      error: function (error) {
        console.error('Error fetching project data:', error);
      }
    });
  }
});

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



