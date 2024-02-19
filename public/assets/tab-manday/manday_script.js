//Get Datatable
$(document).ready( function () {
    $('#manday-table').DataTable({
        scrollX: true,     
    });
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



