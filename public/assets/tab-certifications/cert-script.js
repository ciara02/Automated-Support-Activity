$(document).ready(function () {
    $('#certificationTable').DataTable({
      
       responsive: true,
       deferRender: true,
       scrollX: true,
       scrollCollapse: true,
       fixedColumns: true,
   });

   $(document).on('click', '.clickable-row', function () {
    window.location = $(this).data("href");
});
});