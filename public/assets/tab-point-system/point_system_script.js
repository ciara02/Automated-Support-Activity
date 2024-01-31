////////////////// Point System /////////////////////////////////////////////////////

/////////////////////////////////// Data Table ////////////////////
$(document).ready( function () {
    $('#datatable3').DataTable({
        scrollX: true,     
    });
  });

//////////////////----update radio button value in merit demerit --//////////////////
function updatePoints(level, points) {
    document.getElementById("pointsDisplay1").innerText = `(${level}.00)points`;
    document.getElementById(
        "pointsDisplay2"
    ).innerText = `(${points}.00)amount`;
}

$(document).ready(function () {
    $(".clickable-row").click(function () {
        window.location = $(this).data("href");
    });
});
