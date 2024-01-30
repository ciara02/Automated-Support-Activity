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

///////////////////////////////////////-fetch data-//////////////////////////////////
$(document).ready(function () {

    $(".clickable-row").click(function () {
        var recordId = $(this).data("type");

        // Fetch data using AJAX
        $.ajax({
            url: "{{ route('tab-point-system.edit-merit-demerit') }}",
            type: "GET",
            data: { id: recordId },
            success: function (data) {
                // Handle the fetched data, you can display it in a modal or wherever you want
                console.log(data);
            },
            error: function () {
                console.log("Error fetching data");
            }
        });
    });
});





