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
      var rowIndex = $(this).index();
      var cellContent = $(this).find('td:eq(1)').text();
      alert("Row Index: " + rowIndex +"\n"+ "Project Name: " + cellContent);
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



