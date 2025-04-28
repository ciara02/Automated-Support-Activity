document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('fileddate_approval');
  const originalDate = input.value; // format: YYYY-MM-DD

  if (originalDate) {
      const [year, month, day] = originalDate.split('-');
      const date = new Date(year, month - 1, day);
      const options = { year: 'numeric', month: 'short', day: 'numeric' };
      const formatted = date.toLocaleDateString('en-US', options);

      input.value = formatted; // e.g., "Apr 25, 2025"
  }
});

document.addEventListener('DOMContentLoaded', function () {
  const projectCostInput = document.getElementById('ProjectCost_approval');
  const expensesInput = document.getElementById('Expenses_approval');
  const marginInput = document.getElementById('Margin_approval');

  function calculateMargin() {
      let projectCost = parseFloat(projectCostInput.value.replace(/,/g, '')) || 0;
      let expenses = parseFloat(expensesInput.value.replace(/,/g, '')) || 0;
      let margin = projectCost - expenses;

      marginInput.value = margin.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  // Run calculation on input
  projectCostInput.addEventListener('input', calculateMargin);
  expensesInput.addEventListener('input', calculateMargin);
});


const perDiemItems = [
  {
    currency: 'Domestic - PESO',
    rate: '',
    days: '',
    pax: '',
    total: ''
  }
];

const perdiemtbody = document.querySelector("#perDiemBody");

perDiemItems.forEach(item => {
  const row = document.createElement("tr");

  row.innerHTML = `
    <td><input type="text" class="form-control no-border" name="Currency[]" value="${item.currency}"></td>
    <td><input type="text" class="form-control no-border rate" name="Rate[]" value="${item.rate}"></td>
    <td><input type="text" class="form-control no-border days" name="days[]" value="${item.days}"></td>
    <td><input type="text" class="form-control no-border pax" name="pax[]" value="${item.pax}"></td>
    <td><input type="text" class="form-control no-border total" name="perdiemTotal[]" value="${item.total}" readonly placeholder="0.00"></td>
  `;

  // Append the row to the table body
  perdiemtbody.appendChild(row);

  // Get the inputs
  const rateInput = row.querySelector('.rate');
  const daysInput = row.querySelector('.days');
  const paxInput = row.querySelector('.pax');
  const totalInput = row.querySelector('.total');

  function calculateTotal() {
    const rate = parseFloat(rateInput.value.replace(/,/g, '')) || 0;
    const days = parseFloat(daysInput.value.replace(/,/g, '')) || 0;
    const pax = parseFloat(paxInput.value.replace(/,/g, '')) || 0;
    const total = rate * days * pax;

    totalInput.value = total.toLocaleString(undefined, {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });

    updateGrandTotal();
  }

  // Attach the input listeners
  [rateInput, daysInput, paxInput].forEach(input => {
    input.addEventListener('input', calculateTotal);
  });
});


const transpoItems = [
  { date: "", itemDesc: "", from: "", to: "", amount: "", total: "" },
  { date: "", itemDesc: "", from: "", to: "", amount: "", total: "" },
  { date: "", itemDesc: "", from: "", to: "", amount: "", total: "" },
  { date: "", itemDesc: "", from: "", to: "", amount: "", total: "" },
];

const transpoBody = document.getElementById("transpoBody");
let transpoTotalInput; // To store the total input element

function formatNumber(num) {
  return num.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function calculateTranspoTotal() {
  let total = 0;
  document.querySelectorAll('input[name="transAmount[]"]').forEach(input => {
    const value = parseFloat(input.value.replace(/,/g, '')) || 0;
    total += value;
  });
  if (transpoTotalInput) {
    transpoTotalInput.value = formatNumber(total);
  }

  updateGrandTotal();
}

transpoItems.forEach((item, index) => {
  const row = document.createElement("tr");
  row.innerHTML = `
    <td><input type="date" class="form-control no-border" name="Date[]"></td>
    <td><input type="text" class="form-control no-border" name="itemDesc[]" value="${item.itemDesc}"></td>
    <td><input type="text" class="form-control no-border" name="From[]"></td>
    <td><input type="text" class="form-control no-border" name="To[]"></td>
    <td><input type="text" class="form-control no-border transAmount" name="transAmount[]" placeholder="0.00"></td>
    ${index === 0 ? `<td rowspan="${transpoItems.length}">
      <input type="text" class="form-control no-border" name="transpoTotal[]" readonly placeholder="0.00">
    </td>` : ''}
  `;

  transpoBody.appendChild(row);

  // Store the reference to the total input field
  if (index === 0) {
    transpoTotalInput = row.querySelector('input[name="transpoTotal[]"]');
  }

  // Attach event listener to amount field
  const amountInput = row.querySelector('input[name="transAmount[]"]');
  amountInput.addEventListener('input', calculateTranspoTotal);
});

  
const accItems = [
  { hotel: "", rate: "", rooms: "", nights: "", amount: "", total: "" },
  { hotel: "", rate: "", rooms: "", nights: "", amount: "", total: "" },
  { hotel: "", rate: "", rooms: "", nights: "", amount: "", total: "" }
];

const accBody = document.getElementById("accBody");
let accTotalInput; // For storing total field reference

function formatNumber(num) {
  return num.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function calculateAccTotal() {
  let total = 0;
  document.querySelectorAll('input[name="accAmount[]"]').forEach(input => {
    const val = parseFloat(input.value.replace(/,/g, '')) || 0;
    total += val;
  });
  if (accTotalInput) {
    accTotalInput.value = formatNumber(total);
  }
  updateGrandTotal();
}

accItems.forEach((item, index) => {
  const row = document.createElement("tr");
  row.innerHTML = `
    <td><input type="text" class="form-control no-border hotel" name="Hotel[]" value="${item.hotel}"></td>
    <td><input type="text" class="form-control no-border dailyRate" name="DailyRate[]" value="${item.rate}"></td>
    <td><input type="text" class="form-control no-border rooms" name="rooms[]" value="${item.rooms}"></td>
    <td><input type="text" class="form-control no-border nights" name="nights[]" value="${item.nights}"></td>
    <td><input type="text" class="form-control no-border accAmount" name="accAmount[]" readonly></td>
    ${index === 0 ? `<td rowspan="${accItems.length}">
      <input type="text" class="form-control no-border" name="accTotal[]" readonly>
    </td>` : ''}
  `;
  accBody.appendChild(row);

  if (index === 0) {
    accTotalInput = row.querySelector('input[name="accTotal[]"]');
  }

  const dailyRateInput = row.querySelector('.dailyRate');
  const roomsInput = row.querySelector('.rooms');
  const nightsInput = row.querySelector('.nights');
  const amountInput = row.querySelector('.accAmount');

  function updateAmount() {
    const dailyRate = parseFloat(dailyRateInput.value) || 0;
    const rooms = parseFloat(roomsInput.value) || 0;
    const nights = parseFloat(nightsInput.value) || 0;
    const amount = dailyRate * rooms * nights;
    amountInput.value = amount.toFixed(2);
    calculateAccTotal(); // Update total after changing amount
  }

  dailyRateInput.addEventListener('input', updateAmount);
  roomsInput.addEventListener('input', updateAmount);
  nightsInput.addEventListener('input', updateAmount);

  // Initial calculation
  updateAmount();
});

// Function to calculate total
function calculateAccTotal() {
  const amountInputs = document.querySelectorAll('.accAmount');
  let total = 0;
  amountInputs.forEach(input => {
    total += parseFloat(input.value) || 0;
  });
  if (accTotalInput) {
    accTotalInput.value = total.toFixed(2);
  }
  updateGrandTotal();

}

  
  
const particulars = [
  "Excess Baggage",
  "Airport Tax",
  "Terminal Fee",
  "Contingency Fund",
  "Others, Pls. Specify:"
];

const tbody = document.getElementById("miscBody");
let miscTotalInput; // reference for total field

function formatNumber(num) {
  return num.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function calculateMiscTotal() {
  let total = 0;
  const rows = tbody.querySelectorAll("tr");

  rows.forEach(row => {
    const paxInput = row.querySelector('input[name="miscPax[]"]');
    const amountInput = row.querySelector('input[name="miscAmount[]"]');

    if (paxInput && amountInput) {
      const pax = parseFloat(paxInput.value.replace(/,/g, '')) || 0;
      const amount = parseFloat(amountInput.value.replace(/,/g, '')) || 0;
      const subtotal = pax * amount;
      total += subtotal;
    }
  });

  if (miscTotalInput) {
    miscTotalInput.value = formatNumber(total).replace(/,/g, '');
  }

  updateGrandTotal(); // assuming you have this function
}

// Create rows dynamically
particulars.forEach((item, index) => {
  const row = document.createElement("tr");
  row.innerHTML = `
    <td><input type="text" class="form-control no-border" name="particulars[]" value="${item}"></td>
    <td><input type="text" class="form-control no-border" name="miscPax[]"></td>
    <td><input type="text" class="form-control no-border" name="miscAmount[]" placeholder="0.00"></td>
    ${index === 0 ? `<td rowspan="${particulars.length}">
      <input type="text" class="form-control no-border miscTotal" name="miscTotal[]" readonly placeholder="0.00">
    </td>` : ''}
  `;
  tbody.appendChild(row);

  // Store reference to total field
  if (index === 0) {
    miscTotalInput = row.querySelector('input[name="miscTotal[]"]');
  }

  // Add listeners to both pax and amount input for real-time calculation
  const paxInput = row.querySelector('input[name="miscPax[]"]');
  const amountInput = row.querySelector('input[name="miscAmount[]"]');

  if (paxInput) paxInput.addEventListener("input", calculateMiscTotal);
  if (amountInput) amountInput.addEventListener("input", calculateMiscTotal);
});

  
  document.addEventListener('DOMContentLoaded', function () {
    const division1 = document.getElementById('division1');
    const division2 = document.getElementById('division2');

    division1.addEventListener('change', function () {
        if (this.value === 'TPSA') {
            division2.value = 'TPSA2';
        } else if (this.value === 'TPSB') {
            division2.value = 'TPSB2';
        }
    });
});

function updateGrandTotal() {
  let grandTotal = 0;

  // Per Diem Totals
  document.querySelectorAll('input[name="perdiemTotal[]"]').forEach(input => {
    grandTotal += parseFloat(input.value.replace(/,/g, '')) || 0;
  });

  // Transpo Total
  const transpoInput = document.querySelector('input[name="transpoTotal[]"]');
  if (transpoInput) {
    grandTotal += parseFloat(transpoInput.value.replace(/,/g, '')) || 0;
  }

  // Accommodation Total
  const accInput = document.querySelector('input[name="accTotal[]"]');
  if (accInput) {
    grandTotal += parseFloat(accInput.value.replace(/,/g, '')) || 0;
  }

  // Miscellaneous Total
  const miscInput = document.querySelector('input[name="miscTotal[]"]');
  if (miscInput) {
    grandTotal += parseFloat(miscInput.value.replace(/,/g, '')) || 0;
  }

  // Update grand total field
  const grandTotalField = document.getElementById('grandTotal');
  if (grandTotalField) {
    grandTotalField.value = formatNumber(grandTotal).replace(/,/g, '');
  }
}

$('#confirmBtn').hide();

$(document).ready(function() {
  $('#saveRequest').on('click', function() {
    $('#projstatus').html("<div class='alert alert-warning'>DRAFT</div>");
    let projectID = $('#projectID').val();

    let perdiemItems = [];
    let transpoItems = [];
    let accData = [];
    let miscData = [];

    console.log('Fetching rows from perDiemBody...');
    
    $('#perDiemBody tr').each(function() {
        // Find input values in the current row
        var currency = $(this).find('input[name="Currency[]"]').val();
        var rate = $(this).find('input[name="Rate[]"]').val();
        var days = $(this).find('input[name="days[]"]').val();
        var pax = $(this).find('input[name="pax[]"]').val();
        var total = $(this).find('input[name="perdiemTotal[]"]').val();
      
        // Only push if there's actual data in any of the fields
        if (currency || rate || days || pax || total) {
            perdiemItems.push({
                currency: currency,
                rate: rate,
                days: days,
                pax: pax,
                total: total
            });
        }
    });

    $('#transpoBody tr').each(function() {
      var date = $(this).find('input[name="Date[]"]').val();
      var itemDesc = $(this).find('input[name="itemDesc[]"]').val();
      var from = $(this).find('input[name="From[]"]').val();
      var to = $(this).find('input[name="To[]"]').val();
      var amount = $(this).find('input[name="transAmount[]"]').val();
      var total = $(this).find('input[name="transpoTotal[]"]').val();
    
      // Only push if there's actual data
      if (date || itemDesc || from || to || amount || total) {
        transpoItems.push({
          date: date,
          itemDesc: itemDesc,
          from: from,
          to: to,
          amount: amount,
          total: total
        });
      }
    });
    
    $('#accBody tr').each(function() {
      var hotel = $(this).find('input[name="Hotel[]"]').val();
      var dailyRate = $(this).find('input[name="DailyRate[]"]').val();
      var rooms = $(this).find('input[name="rooms[]"]').val();
      var nights = $(this).find('input[name="nights[]"]').val();
      var amount = $(this).find('input[name="accAmount[]"]').val();
      var total = $(this).find('input[name="accTotal[]"]').val();
  
      if (hotel || dailyRate || rooms || nights || amount || total) {
        accData.push({
          hotel: hotel,
          rate: dailyRate,
          rooms: rooms,
          nights: nights,
          amount: amount,
          total: total
        });
      }
    });

    $('#miscBody tr').each(function() {
      var particular = $(this).find('input[name="particulars[]"]').val();
      var pax = $(this).find('input[name="miscPax[]"]').val();
      var amount = $(this).find('input[name="miscAmount[]"]').val();
      var total = $(this).find('input[name="miscTotal[]"]').val();
  
      if (particular || pax || amount || total) {
        miscData.push({
          particular: particular,
          pax: pax,
          amount: amount,
          total: total
        });
      }
    });


      var formData = {
          projectID: projectID,
          status: $('#projstatus').val(), 
          requestedby_approval: $('#requestedby_approval').val(),
          fileddate_approval: $('#fileddate_approval').val(),
          PersonImplement_approval: $('#PersonImplement_approval').val(),
          Reseller_approval: $('#Reseller_approval').val(),
          Project_approval: $('#Project_approval').val(),
          Contact_approval: $('#Contact_approval').val(),
          Location_approval: $('#Location_approval').val(),
          Emailaddress_approval: $('#Emailaddress_approval').val(),
          Datestart_approval: $('#Datestart_approval').val(),
          Enduser_approval: $('#Enduser_approval').val(),
          Dateend_approval: $('#Dateend_approval').val(),
          ContactPerson_approval: $('#ContactPerson_approval').val(),
          Mandays_approval: $('#Mandays_approval').val(),
          Emailaddress2_approval: $('#Emailaddress2_approval').val(),
          Costmanday_approval: $('#Costmanday_approval').val(),
          Address_approval: $('#Address_approval').val(),
          ProjectCost_approval: $('#ProjectCost_approval').val(),
          PONumber_approval: $('#PONumber_approval').val(),
          SONumber_approval: $('#SONumber_approval').val(),
          Expenses_approval: $('#Expenses_approval').val(),
          PaymentStatus_approval: $('#PaymentStatus_approval').val(),
          Margin_approval: $('#Margin_approval').val(),
          margin: $('#margin1').is(':checked') ? 1 : 0,  
          parkedFunds: $('#parkedFunds').is(':checked') ? 1 : 0,  
          others: $('#others').is(':checked') ? 1 : 0,          
          charged_others: $('#charged_others').val(),
          division1: $('#division1').val(),
          division2: $('#division2').val(),
          prodLine_approval: $('#prodLine_approval').val(),
          DigiOne: $('#DigiOne').is(':checked') ? 1 : 0,
          MarketingEvent: $('#MarketingEvent').is(':checked') ? 1 : 0,
          Travel: $('#Travel').is(':checked') ? 1 : 0,
          Training: $('#Training').is(':checked') ? 1 : 0,
          Promos: $('#Promos').is(':checked') ? 1 : 0,
          Advertising: $('#Advertising').is(':checked') ? 1 : 0,
          Freight: $('#Freight').is(':checked') ? 1 : 0,
          Representation: $('#Representation').is(':checked') ? 1 : 0,
          expenses_Others: $('#expenses_Others').is(':checked') ? 1 : 0,
          expenses_others_input: $('#expenses_others_input').val(),
          grandTotal: $('#grandTotal').val(),

          perdiem: perdiemItems,
          transpo: transpoItems,
          accommodation: accData,
          miscFee: miscData,

      };

      $.ajax({
        url: '/save-cash-advance', // your endpoint URL
        type: 'POST',
        data: formData,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // if you're using Laravel
        },
        beforeSend: function() {
            // Confirmation dialog before saving
            Swal.fire({
                title: 'Are you sure you want to save?',
                text: 'Once saved, the data will not be editable.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Save it!',
                cancelButtonText: 'No, Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                $('#confirmBtn').show();
                $('#saveRequest').hide();
                    $.ajax({
                        url: '/save-cash-advance',
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // if you're using Laravel
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Saved successfully!',
                                text: 'Your data has been saved and is not editable.',
                            });
                            console.log(response);
                        },
                        error: function(xhr, status, error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Saving failed!',
                                text: 'There was an error saving your data. Please try again.',
                            });
    
                            // Optionally, log the JSON response if available
                            if (xhr.responseJSON) {
                                console.error('Response JSON:', xhr.responseJSON); // If the server returns JSON error message
                            }
                        }
                    });
                } else {
                    // If the user cancels, show a message or do nothing
                    Swal.fire('Cancelled', 'Your data was not saved.', 'info');
                }
            });
        }
    });      
  });
});
