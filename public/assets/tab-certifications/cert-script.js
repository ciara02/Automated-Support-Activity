$(document).ready(function () {
    $('#certificationTable').DataTable({
      
       responsive: true,
       deferRender: true,
       scrollX: true,
       scrollCollapse: true,
       fixedColumns: true,
   });

   $(document).on('click', '.clickable-row', function () {
    // Get data from the clicked row
    var rowData = $(this).data('row-data');

});
});
