// /////////////////////// -- Calling DataTable -- //////////////////////
$(document).ready(function () {
    $('#project-table').DataTable({
        scrollX: true,
    });
});

// /////////////////////// -- Clickable Datatable -- //////////////////////

$(document).ready(function () {
    $('#project-table').DataTable();

    $('#project-table tbody').on('click', 'tr', function () {
        // Get the column data
        var projectCode = $(this).find('td:eq(0)').text();
        var projectName = $(this).find('td:eq(1)').text();
        var datefiled = $(this).find('td:eq(2)').text();
        var b_unit = $(this).find('td:eq(3)').text();
        var p_line = $(this).find('td:eq(4)').text();
        var service_cat = $(this).find('td:eq(5)').text();
        var or = $(this).find('td:eq(6)').text();
        var inv = $(this).find('td:eq(7)').text();
        var mbs = $(this).find('td:eq(8)').text();
        var po = $(this).find('td:eq(9)').text();
        var so = $(this).find('td:eq(10)').text();
        var ft = $(this).find('td:eq(11)').text();
        var start_date = $(this).find('td:eq(12)').text();
        var end_date = $(this).find('td:eq(13)').text();
        var proj_amount = $(this).find('td:eq(14)').text();
        var completed = $(this).find('td:eq(15)').text();
        var reseller = $(this).find('td:eq(16)').text();
        var end_user = $(this).find('td:eq(17)').text();
        var p_manday = $(this).find('td:eq(18)').text();
        var f_status = $(this).find('td:eq(19)').text();
        var signoff_status = $(this).find('td:eq(21)').text();
        var special_ins = $(this).find('td:eq(22)').text();

        // Populate the modal with the captured project code and name
        $('#project_code').val(projectCode);
        $('#project_name').val(projectName);
        $('#date_filed').val(datefiled);
        $('#business_unit').val(b_unit);
        $('#product_line').val(p_line);
        $('#serv_category').val(service_cat);
        $('#orig_receipt').val(or);
        $('#inv').val(inv);
        $('#mbs').val(mbs);
        $('#po').val(po);
        $('#so').val(so);
        $('#ft').val(ft);
        $('#start_date').val(start_date);
        $('#end_date').val(end_date);
        $('#proj_amount').val(proj_amount);
        $('#completed').val(completed);
        $('#reseller').val(reseller);
        $('#end_user').val(end_user);
        $('#proj_manday').val(p_manday);
        $('#financial_status').val(f_status);
        $('#sign-off_status').val(signoff_status);
        $('#special_instruction').val(special_ins);

        // Activate the modal
        $('#edit_datatable_row').modal('show');
    });

    $('#project-table td').on('click', function () {

        // Remove previous highlight class
        $(this).closest('table').find('tr.highlight').removeClass('highlight');

        // add highlight to the parent tr of the clicked td
        $(this).parent('tr').addClass("highlight");
    });
});

//////////////////////////Enable/Disable New Project/Opportunity Button/////////////////////////////

$(document).ready(function () {
    $(".projcategory").change(function () {
        var projcatdropdown = $("#projectcategorydropdown").val();

        var newproj_opportunitybtn = $("#newproj_opportunity");

        if (projcatdropdown === "Maintain Projects") {
            newproj_opportunitybtn.prop('disabled', false).removeClass('disabled');
        } else {
            newproj_opportunitybtn.prop('disabled', true).addClass('disabled');
        }
    });
});


 ////////////////////////// Get Project Name use as parameters /////////////////////////////

$(document).ready(function () {
    $('#project-table tbody').on('click', 'tr', function () {
        var projectName = $(this).find('td:eq(1)').text();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: '/tab-activity/getProjName',
            method: 'POST',
            data: {
                projName: projectName
            },
            success: function (response) {
                console.log('Success', response);

                // empty the container first
                $("#engineerInputsContainer").empty();

                response.forEach(function (project) {
                    project.eng_names.forEach(function (eng_name, index) {
                        var projectId = project.project_ids[index]; // get corresponding project_id

                        var inputHTML = '<div class="col-md-12 d-flex align-items-center gap-2 mt-2">\
                  <label for="engr_name" class="form-label">Engineer Name:</label>\
                  <input type="text" class="form-control engr_name" placeholder=""\
                      value="' + eng_name + '" required>\
                  <label for="man_day" class="form-label">Project Id:</label>\
                  <input type="text" class="form-control man_day" placeholder=""\
                      value="' + projectId + '" required>\
                      <a href="/tab-manday/index?engName=' + encodeURIComponent(eng_name) + '&projectId=' + encodeURIComponent(projectId) + '" class="btn btn-info">Manday</a></div>';

                        // Append it to the container
                        $("#engineerInputsContainer").append(inputHTML);
                    });
                });
            },
            error: function (xhr, status, error) {
                console.error('Error:', xhr.responseText);
            }
        });
    });
});

//////////////////////////// Report Filter /////////////////////////////

$(document).ready(function () {
    $('#filterButton').click(function () {

        var startDate = $('#startDate').val();
        var endDate = $('#endDate').val();
        var projectCategory = $('#projectcategorydropdown').val();

        $.ajax({
            url: '/tab-report/DigiKnowEngr',
            type: "GET",
            data: {
                startDate: startDate,
                endDate: endDate,
                projectCategory: projectCategory
            },
            success: function (response) {
                console.log('Success', response);

                $('#project-table').DataTable().clear().destroy();
                $('#project-table thead').empty();

                var columns;

                if (projectCategory === "DigiKnow Per Product Line") {
                    columns = [
                        { title: "Product Line", data: "ProductLine" },
                        { title: "Activity Date", data: "ar_activityDate" },
                        { title: "Engineer Name", data: "engr_name" },
                        { title: "Activity Details", data: "ar_activity" },
                        { title: "Category", data: "report_name" },
                        { title: "Activity Type", data: "type_name" },
                        { title: "Reseller", data: "ar_resellers" },
                        { title: "End User", data: "ar_endUser" },
                        { title: "Status", data: "status_name" },
                        { title: "Venue", data: "ar_venue" }
                    ];
                }

                if (projectCategory === "DigiKnow Per Engineer") {
                    columns = [
                        { title: "Engineer Name", data: "engr_name" },
                        { title: "Activity Date", data: "ar_activityDate" },
                        { title: "Product Line", data: "ProductLine" },
                        { title: "Activity Details", data: "ar_activity" },
                        { title: "Category", data: "report_name" },
                        { title: "Activity Type", data: "type_name" },
                        { title: "Reseller", data: "ar_resellers" },
                        { title: "End User", data: "ar_endUser" },
                        { title: "Status", data: "status_name" },
                        { title: "Venue", data: "ar_venue" }
                    ];
                }

                if (projectCategory === "Ongoing Projects") {
                    columns = [
                        { title: "Project Name", data: "proj_name" },
                        { title: "Start Date", data: "proj_startDate" },
                        { title: "End Date", data: "proj_endDate" },
                        { title: "Project Amount", data: "proj_amount" },
                        { title: "Status", data: "status" },
                        { title: "Completed", data: "approved_date" },
                        { title: "Reseller", data: "reseller" },
                        { title: "End User", data: "endUser" },
                    ];
                }


                if (projectCategory === "Project Progress Report") {
                    columns = [
                        { title: "Project Name", data: "proj_name" },
                        { title: "Activity Date", data: "ar_activityDate" },
                        { title: "Status", data: "status_name" },
                        { title: "Activity Details", data: "ar_activity" },
                        { title: "Date From", data: "reported_key_time" },
                        { title: "Date To", data: "exited_key_time" },
                        { title: "Category", data: "report_name" },
                        { title: "Activity Type", data: "type_name" },
                        { title: "Product Line", data: "ar_productLine" },
                        { title: "Resellers", data: "ar_resellers" },
                        { title: "End User", data: "ar_endUser" },
                        { title: "Venue", data: "ar_venue" },
                    ];
                }

                if (projectCategory === "Solution Center") {
                    columns = [

                        { title: "Activity Date", data: "ar_activityDate" },
                        {
                            title: "Product Line",
                            data: "ProductLine",
                            render: function (data, type, row) {

                                var productLines = data.split(',').map(function (item) {
                                    return item.trim();
                                });

                                // Remove duplicate product lines by converting the array to a Set
                                var uniqueProductLines = [...new Set(productLines)];

                                // Join the unique product lines back into a single string
                                return uniqueProductLines.join(', ');
                            }
                        },

                        {
                            title: "Engineer Name",
                            data: "engr_name",
                            render: function (data, type, row) {
                                // Split the engineer names into an array
                                var engineerNames = data.split(',');

                                // Remove duplicate engineer names by converting the array to a Set
                                var uniqueEngineerNames = [...new Set(engineerNames)];

                                // Join the unique engineer names back into a single string
                                return uniqueEngineerNames.join(', ');
                            }
                        },

                        {
                            title: "Activity Details",
                            data: "ar_activity",
                            render: function (data, type, row) {
                                // Split the engineer names into an array
                                var Activity = data.split(',');

                                // Remove duplicate engineer names by converting the array to a Set
                                var uniqueActivity = [...new Set(Activity)];

                                // Join the unique engineer names back into a single string
                                return uniqueActivity.join(', ');
                            }
                        },

                        {
                            title: "Category",
                            data: "report_name",
                            render: function (data, type, row) {
                                // Split the engineer names into an array
                                var category = data.split(',');

                                // Remove duplicate engineer names by converting the array to a Set
                                var uniquecategory = [...new Set(category)];

                                // Join the unique engineer names back into a single string
                                return uniquecategory.join(', ');
                            }
                        },

                        {
                            title: "Activity Type",
                            data: "type_name",
                            render: function (data, type, row) {
                                // Split the engineer names into an array
                                var ActivityType = data.split(',');

                                // Remove duplicate engineer names by converting the array to a Set
                                var uniqueActivityType = [...new Set(ActivityType)];

                                // Join the unique engineer names back into a single string
                                return uniqueActivityType.join(', ');
                            }
                        },


                        {
                            title: "Reseller",
                            data: "ar_resellers",
                            render: function (data, type, row) {
                                // Split the engineer names into an array
                                var Reseller = data.split(',');

                                // Remove duplicate engineer names by converting the array to a Set
                                var uniqueReseller = [...new Set(Reseller)];

                                // Join the unique engineer names back into a single string
                                return uniqueReseller.join(', ');
                            }
                        },

                        {
                            title: "End User",
                            data: "ar_endUser",
                            render: function (data, type, row) {
                                // Split the engineer names into an array
                                var EndUser = data.split(',');

                                // Remove duplicate engineer names by converting the array to a Set
                                var uniqueEndUser = [...new Set(EndUser)];

                                // Join the unique engineer names back into a single string
                                return uniqueEndUser.join(', ');
                            }
                        },

                        {
                            title: "Status",
                            data: "status_name",
                            render: function (data, type, row) {
                                // Split the engineer names into an array
                                var Status = data.split(',');

                                // Remove duplicate engineer names by converting the array to a Set
                                var uniqueStatus = [...new Set(Status)];

                                // Join the unique engineer names back into a single string
                                return uniqueStatus.join(', ');
                            }
                        },

                        {
                            title: "Venue",
                            data: "ar_venue",
                            render: function (data, type, row) {
                                // Split the engineer names into an array
                                var Venue = data.split(',');

                                // Remove duplicate engineer names by converting the array to a Set
                                var uniqueVenue = [...new Set(Venue)];

                                // Join the unique engineer names back into a single string
                                return uniqueVenue.join(', ');
                            }
                        },


                    ];
                }

                        
                if (projectCategory === "Solution Center per Product Line") {
                    columns = [
                       
                        { title: "Activity Date", data: "ar_activityDate" },
                        { title: "Product Line", data: "ProductLine" },
                        { title: "Engineer Name", data: "engr_name" },
                        { title: "Activity Details", data: "ar_activity" },
                        { title: "Category", data: "report_name" },
                        { title: "Activity Type", data: "type_name" },
                        { title: "Reseller", data: "ar_resellers" },
                        { title: "End User", data: "ar_endUser" },
                        { title: "Status", data: "status_name" },
                        { title: "Venue", data: "ar_venue" },
                    ];
                }

                if (projectCategory === "sTraCert") {
                    columns = [
                       
                        { title: "Activity Date", data: "ar_activityDate" },
                        { title: "Product Line", data: "ProductLine" },
                        { title: "Engineer Name", data: "engr_name" },
                        { title: "Activity Details", data: "ar_activity" },
                        { title: "Category", data: "report_name" },
                        { title: "Activity Type", data: "type_name" },
                        { title: "Reseller", data: "ar_resellers" },
                        { title: "End User", data: "ar_endUser" },
                        { title: "Status", data: "status_name" },
                        { title: "Venue", data: "ar_venue" },
                    ];
                }

                if (projectCategory === "Compiled Reports") {
                    columns = [
                       
                        { title: "Activity Date", data: "ar_activityDate" },
                        { title: "Project Name", data: "proj_name" },
                        { title: "Reference #", data: "ar_refNo" },
                        // { title: "engr_name", data: "" },
                        // { title: "timeExpected", data: "" },
                        // { title: "timeReported", data: "" },
                        // { title: "timeExited", data: "" },
                        // { title: "category", data: "" },
                        // { title: "ar_activity", data: "" },
                        // { title: "program", data: "" },

                        // { title: "ar_productLine", data: "" },
                        // { title: "ar_productCode", data: "" },
                        // { title: "ar_resellers", data: "" },
                        // { title: "ar_resellers_contact", data: "" },
                        // { title: "ar_resellers_phoneEmail", data: "" },
                        // { title: "ar_endUser", data: "" },
                        // { title: "ar_endUser_contact", data: "" },

                        // { title: "ar_endUser_loc", data: "" },
                        // { title: "ar_endUser_phoneEmail", data: "" },
                        // { title: "ar_custRequirements", data: "" },
                        // { title: "Participants", data: "" },
                        // { title: "ar_activityDone", data: "" },
                        // { title: "ar_agreements", data: "" },
                        // { title: "ar_targetDate", data: "" },

                        // { title: "ar_details", data: "" },
                        // { title: "ar_owner", data: "" },
                        // { title: "activityType", data: "" },
                        // { title: "ar_title", data: "" },
                        // { title: "ar_examName", data: "" },
                        // { title: "ar_takeStatus", data: "" },
                        // { title: "ar_score", data: "" },

                        // { title: "examType", data: "" },
                        // { title: "incentiveName", data: "" },
                        // { title: "ar_incAmount", data: "" },
                        // { title: "incentiveStatus", data: "" },
                        // { title: "ar_prodLearned", data: "" },
                        // { title: "ar_trainingName", data: "" },
                        // { title: "ar_location", data: "" },

                        // { title: "ar_speakers", data: "" },
                        // { title: "ar_projName", data: "" },
                        // { title: "ar_compPercent", data: "" },
                        // { title: "ar_perfectAtt", data: "" },
                        // { title: "ar_memoDetails", data: "" },
                        // { title: "ar_memoIssued", data: "" },
                        // { title: "ar_feedbackEngr", data: "" },

                        // { title: "ar_rating", data: "" },
                        // { title: "ar_POCproductModel", data: "" },
                        // { title: "ar_POCassetOrCode", data: "" },
                        // { title: "ar_POCdateStart", data: "" },
                        // { title: "ar_POCdateEnd", data: "" },
                        // { title: "ar_topic", data: "" },
                        // { title: "ar_dateStart", data: "" },

                        // { title: "ar_dateEnd", data: "" },
                        // { title: "ar_venue", data: "" },
                        // { title: "ar_requester", data: "" },
                        // { title: "proj_code", data: "" },
                        // { title: "status", data: "" },
    
                    ];
                }


                $('#project-table').DataTable(
                    {
                        scrollX: true,
                        data: response,
                        columns: columns
                    });


            },
            error: function (xhr, status, error) {
                console.error('Error:', xhr.responseText);
            }
        });
    });
});