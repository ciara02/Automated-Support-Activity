$(document).ready(function () {
    $('#searchMethod').submit(function (e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: $(this).attr('action'), 
            method: $(this).attr('method'), 
            data: formData, 
            dataType: 'json', 
            success: function (response) {
                if (response.status === 'success') {
                    console.log(response.data);
                    var url = '/tab-activity.index?data=' + encodeURIComponent(JSON.stringify(response.data));
                    // Redirect to the desired view
                    window.location.href = url;
                    
                    // Store the data in localStorage
                    localStorage.setItem('act_report_data', JSON.stringify(response.data));
                } else if (response.status === 'info') {
                    window.alert(response.message);
                }
            },
            error: function (xhr, message, error) {
                console.error('Error:', error);
            }
        });
    });
});