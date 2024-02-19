//Get Datatable
$(document).ready( function () {
    $('#manday-table').DataTable({
        scrollX: true,     
    });
  });

    //Highlight clicked row
    $('#manday-table td').on('click', function() {
            
        // Remove previous highlight class
        $(this).closest('table').find('tr.highlight').removeClass('highlight');
        
        // add highlight to the parent tr of the clicked td
        $(this).parent('tr').addClass("highlight");
    });

  // Get Engineer
  $(document).ready(function () {
    $('#engineername').select2({
        width: '100%',
        multiple: true,
        tags: true,
        ajax: {
            url: '/tab-manday/getEngineers',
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
        }
    });
});

//Get Project Name
$(document).ready(function () {
    $('#projname').select2({
        width: '100%',
        multiple: true,
        tags: true,
        ajax: {
            url: '/tab-manday/getProjname',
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
        }
    });
});



