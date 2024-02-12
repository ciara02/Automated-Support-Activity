 // /////////////////////// -- Calling DataTable -- //////////////////////
$(document).ready( function () {
    $('#project-table').DataTable({
        scrollX: true,     
    });
  });

 // /////////////////////// -- Clickable Datatable -- //////////////////////

$(document).ready(function() {
  $('#project-table').DataTable();

  $('#project-table tbody').on('click', 'tr', function() {
      // Get the column data
      var projectCode = $(this).find('td:eq(0)').text();
      var projectName = $(this).find('td:eq(1)').text();
      var datefiled = $(this).find('td:eq(2)').text();

      // Populate the modal with the captured project code and name
      $('#project_code').val(projectCode);
      $('#project_name').val(projectName);
      $('#date_filed').val(datefiled);
     
      // Activate the modal
      $('#edit_datatable_row').modal('show');
  });
});

 //////////////////////////Enable/Disable New Project/Opportunity Button/////////////////////////////

 $(document).ready(function() {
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



