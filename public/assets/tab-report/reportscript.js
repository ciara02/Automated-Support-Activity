
$(document).ready( function () {
    $('#datatable2').DataTable({
        scrollX: true,     
    });
  });


  $(document).ready( function () {
    $('#datatable4').DataTable({
        scrollX: true,     
    });
  });
  
 // /////////////////////// -- Report Analysis -- //////////////////////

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


  


