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

const startInput = document.getElementById("Datestart_approval");
const endInput = document.getElementById("Dateend_approval");

let startPicker, endPicker;
let lastValidStartDate = null;
let lastValidEndDate = null;

startPicker = flatpickr(startInput, {
  dateFormat: "F d, Y",
  onChange: function(selectedDates) {
    const startDate = selectedDates[0];
    const endDate = endPicker.selectedDates[0];
    if (endDate && startDate > endDate) {
      Swal.fire({
        icon: "warning",
        title: "Invalid Start Date",
        text: "Start date cannot be later than the end date.",
      });
      startPicker.setDate(lastValidStartDate || null, false);
    } else {
      lastValidStartDate = startDate;
    }
  }
});

endPicker = flatpickr(endInput, {
  dateFormat: "F d, Y",
  onChange: function(selectedDates) {
    const endDate = selectedDates[0];
    const startDate = startPicker.selectedDates[0];
    if (startDate && endDate < startDate) {
      Swal.fire({
        icon: "warning",
        title: "Invalid End Date",
        text: "End date cannot be earlier than the start date.",
      });
      endPicker.setDate(lastValidEndDate || null, false);
    } else {
      lastValidEndDate = endDate;
    }
  }
});

document.getElementById('Mandays_approval').addEventListener('input', function (e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

document.addEventListener('DOMContentLoaded', function () {
  const projectCostInput = document.getElementById('ProjectCost_approval');
  const expensesInput = document.getElementById('Expenses_approval');
  const marginInput = document.getElementById('Margin_approval');

  function calculateMargin() {
      let projectCost = parseFloat(projectCostInput.value.replace(/,/g, '')) || 0;
      let expenses = parseFloat(expensesInput.value.replace(/,/g, '')) || 0;
      let margin = projectCost - expenses;

      marginInput.value = margin.toFixed(2); 
  }

  // Run calculation on input
  projectCostInput.addEventListener('input', calculateMargin);
  expensesInput.addEventListener('input', calculateMargin);
});

document.addEventListener('DOMContentLoaded', function () {
  const expenseInput = document.getElementById('Expenses_approval');

  // Restrict input to numbers and one decimal point
  expenseInput.addEventListener('input', function () {
    // Allow only digits and a single decimal point
    let cleaned = expenseInput.value.replace(/[^0-9.]/g, '');
    const parts = cleaned.split('.');
    if (parts.length > 2) {
      cleaned = parts[0] + '.' + parts.slice(1).join('');
    }
    expenseInput.value = cleaned;
  });

  // Format on blur
  expenseInput.addEventListener('blur', function () {
    let raw = expenseInput.value.replace(/,/g, '');
    let value = parseFloat(raw);
    if (!isNaN(value)) {
      expenseInput.value = value.toFixed(2);
    }
  });
});

const fetchUrl = hash => `/cash-advance/request/${hash}/json`;

document.addEventListener('DOMContentLoaded', () => {
  let hash = document.getElementById('cashRequestHash')?.value ||
             sessionStorage.getItem('currentHash');

  if (!hash) {
    console.warn('⚠️ No hash found'); return;
  }
  console.log('📦 Hash:', hash);
  loadRecord(hash);
  sessionStorage.removeItem('currentHash');
});

async function loadRecord(hash) {
  try {
    const res  = await fetch(fetchUrl(hash));
    if (!res.ok) throw new Error('Could not load record');
    const d = await res.json();

    renderPerDiemTable(d.perdiem ?? []);
    renderTranspoTable(d.transportation ?? []);
    renderAccommodationTable(d.accommodation ?? []);
    renderMiscTable(d.miscFee ?? []);

  } catch (err) {
    console.error(err);
    Swal.fire('Error', err.message, 'error');
  }
}

/* ================================================================
   PER‑DIEM
================================================================ */

let perdiemRows = [];
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('addPerDiemRow')?.addEventListener('click', addPerDiemRow);
  document.getElementById('removePerDiemRow')?.addEventListener('click', removePerDiemRow);
});
function removePerDiemRow() {
  if (perdiemRows.length > 1) {
    updatePerDiemDataFromInputs();
    perdiemRows.pop();
    renderPerDiemTable(perdiemRows);
  } else {
    Swal.fire('Notice', 'At least one row is required.', 'info');
  }
}

function addPerDiemRow() {
  updatePerDiemDataFromInputs(); 
  perdiemRows.push({
    perDiem_currency: 'Domestic - PESO',
    perDiem_rate: '',
    perDiem_days: '',
    perDiem_pax: '',
    perDiem_total: ''
  });
  renderPerDiemTable(perdiemRows);
}
function updatePerDiemDataFromInputs() {
  const rows = document.querySelectorAll('#perDiemBody tr');
  perdiemRows = Array.from(rows).map(row => {
    const inputs = row.querySelectorAll('input');
    return {
      perDiem_currency: inputs[0]?.value || '',
      perDiem_rate:     inputs[1]?.value || '',
      perDiem_days:     inputs[2]?.value || '',
      perDiem_pax:      inputs[3]?.value || '',
      perDiem_total:    inputs[5]?.value || '0' // hidden input
    };
  });
}


function renderPerDiemTable(rows) {
  perdiemRows = rows; 

  if (!perdiemRows.length)
    perdiemRows = [{ perDiem_currency:'', perDiem_rate:'', perDiem_days:'', perDiem_pax:'', perDiem_total:'' }];

  const html = perdiemRows.map((r, i)=>`
    <tr>
      <td><input type="text"   class="form-control no-border" name="perdiem[][currency]" value="${r.perDiem_currency??''}"></td>
      <td><input type="number" class="form-control no-border rate" name="perdiem[][rate]" value="${r.perDiem_rate??''}"></td>
      <td><input type="number" class="form-control no-border days" name="perdiem[][days]" value="${r.perDiem_days??''}"></td>
      <td><input type="number" class="form-control no-border pax"  name="perdiem[][pax]"  value="${r.perDiem_pax??''}"></td>
      ${i===0?`<td rowspan="${perdiemRows.length}"><input id="grandPerdiem" class="form-control no-border" readonly></td>`:''}
      <input type="hidden" name="perdiemTotal[]" value="${r.perDiem_total??0}">
    </tr>`).join('');
  perDiemBody.innerHTML = html;

  perDiemBody.querySelectorAll('.rate,.days,.pax').forEach(inp=>inp.addEventListener('input', calcPerDiem));
  calcPerDiem();
}


function calcPerDiem(){
  let total=0;
  document.querySelectorAll('input[name="perdiemTotal[]"]').forEach(h=>{
    const row=h.closest('tr');
    const rate =+row.querySelector('.rate').value||0;
    const days =+row.querySelector('.days').value||0;
    const pax  =+row.querySelector('.pax').value ||0;
    const sub  =rate*days*pax;
    h.value=sub.toFixed(2);
    total+=sub;
  });
  document.getElementById('grandPerdiem').value=total.toFixed(2);
  updateGrandTotal();
}

/* ================================================================
   TRANSPORTATION
================================================================ */
// script.js
let transpoRows = [];
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('addTranspoRow')?.addEventListener('click', addTranspoRow);
  document.getElementById('removeTranspoRow')?.addEventListener('click', removeTranspoRow);
});

function removeTranspoRow() {
  if (transpoRows.length > 1) {
    transpoRows.pop();
    renderTranspoTable(transpoRows);
  } else {
    Swal.fire('Notice', 'At least one row is required.', 'info');
  }
}
async function loadRecord(hash) {
  try {
    const res = await fetch(fetchUrl(hash));
    if (!res.ok) throw new Error('Could not load record');
    const d = await res.json();

    transpoRows = d.transportation ?? [];
    renderTranspoTable(transpoRows);
    renderPerDiemTable(d.perdiem ?? []);
    renderAccommodationTable(d.accommodation ?? []);
    renderMiscTable(d.miscFee ?? []);
  } catch (err) {
    console.error(err);
    Swal.fire('Error', err.message, 'error');
  }
}

function addTranspoRow() {
  updateTranspoDataFromInputs();

  transpoRows.push({
    transpo_date: '',
    transpo_description: '',
    transpo_from: '',
    transpo_to: '',
    transpo_amount: ''
  });

  renderTranspoTable(transpoRows);
}
function updateTranspoDataFromInputs() {
  const rows = document.querySelectorAll('#transpoBody tr');
  transpoRows = Array.from(rows).map(row => {
    const inputs = row.querySelectorAll('input');
    return {
      transpo_date: inputs[0]?.value || '',
      transpo_description: inputs[1]?.value || '',
      transpo_from: inputs[2]?.value || '',
      transpo_to: inputs[3]?.value || '',
      transpo_amount: inputs[4]?.value || ''
    };
  });
}


function renderTranspoTable(data) {
  transpoRows = data?.length ? data : [{
    transpo_date: '',
    transpo_description: '',
    transpo_from: '',
    transpo_to: '',
    transpo_amount: ''
  }];

  console.log('Rendering transpo table with rows:', transpoRows.length);

  const transpoBody = document.getElementById('transpoBody');

  const html = transpoRows.map((r, i) => `
    <tr>
      <td><input type="date" class="form-control no-border transDate" name="transpo[][date]" value="${r.transpo_date || ''}"></td>
      <td><input type="text" class="form-control no-border" name="transpo[][description]" value="${r.transpo_description || ''}"></td>
      <td><input type="text" class="form-control no-border" name="transpo[][from]" value="${r.transpo_from || ''}"></td>
      <td><input type="text" class="form-control no-border" name="transpo[][to]" value="${r.transpo_to || ''}"></td>
      <td><input type="number" class="form-control no-border transAmt" name="transpo[][amount]" value="${r.transpo_amount || ''}"></td>
      ${i === 0
        ? `<td id="transpoTotalCell" rowspan="${transpoRows.length}"><input id="grandTranspoTotal" class="form-control no-border" name="transpo[][total]" readonly></td>`
        : ``}
    </tr>
  `).join('');

  transpoBody.innerHTML = html;

  console.log('Final rendered HTML:', transpoBody.innerHTML);

  transpoBody.querySelectorAll('.transAmt').forEach(inp =>
    inp.addEventListener('input', calcTranspo)
  );

  calcTranspo();
}

function calcTranspo() {
  let total = 0;

  document.querySelectorAll('.transAmt').forEach(inp => {
    const amt = +inp.value || 0;
    total += amt;
  });

  const grandInput = document.getElementById('grandTranspoTotal');
  if (grandInput) {
    grandInput.value = total.toFixed(2);
  }

  updateGrandTotal?.();
}
/* ================================================================
   ACCOMMODATION
================================================================ */
let accommodationRows = [];
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('addAccRow')?.addEventListener('click', addAccommodationRow);
  document.getElementById('removeAccRow')?.addEventListener('click', removeAccommodationRow);
});

function updateAccommodationDataFromInputs() {
  const rows = document.querySelectorAll('#accBody tr');
  accommodationRows = Array.from(rows).map(row => {
    return {
      accom_hotel:  row.querySelector('.hotel')?.value || '',
      accom_rate:   row.querySelector('.rateA')?.value || '',
      accom_rooms:  row.querySelector('.roomsA')?.value || '',
      accom_nights: row.querySelector('.nightsA')?.value || '',
      accom_amount: row.querySelector('.accAmt')?.value || ''
    };
  });
}

function addAccommodationRow() {
  updateAccommodationDataFromInputs();
  accommodationRows.push({
    accom_hotel: '', accom_rate: '', accom_rooms: '', accom_nights: '', accom_amount: ''
  });
  renderAccommodationTable(accommodationRows);
}

function removeAccommodationRow() {
  if (accommodationRows.length > 1) {
    updateAccommodationDataFromInputs();
    accommodationRows.pop();
    renderAccommodationTable(accommodationRows);
  } else {
    Swal.fire('Notice', 'At least one accommodation row is required.', 'info');
  }
}

function renderAccommodationTable(rows) {
  const accBody = document.getElementById('accBody'); // ✅ Declare this
  if (!rows.length) {
    rows = [{ accom_hotel: '', accom_rate: '', accom_rooms: '', accom_nights: '', accom_amount: '' }];
  }
  accommodationRows = rows;

  const html = rows.map((r, i) => `
    <tr>
      <td><input type="text"   class="form-control no-border hotel"     name="accommodation[][hotel]"   value="${r.accom_hotel ?? ''}"></td>
      <td><input type="number" class="form-control no-border rateA"     name="accommodation[][rate]"   value="${r.accom_rate ?? ''}"></td>
      <td><input type="number" class="form-control no-border roomsA"    name="accommodation[][rooms]"  value="${r.accom_rooms ?? ''}"></td>
      <td><input type="number" class="form-control no-border nightsA"   name="accommodation[][nights]" value="${r.accom_nights ?? ''}"></td>
      <td><input type="number" class="form-control no-border accAmt"    name="accommodation[][amount]"  readonly value="${r.accom_amount ?? ''}"></td>
      ${i === 0 ? `<td rowspan="${rows.length}"><input id="grandAccTotal" class="form-control no-border" name="accommodation[][total]" readonly></td>` : ''}
    </tr>`).join('');

  accBody.innerHTML = html;

  accBody.querySelectorAll('.rateA,.roomsA,.nightsA').forEach(i =>
    i.addEventListener('input', recalcAccRow)
  );

  accBody.querySelectorAll('tr').forEach(recalcAccRow);
  calcAcc();
}

function recalcAccRow(tr) {
  tr = tr.target ? tr.target.closest('tr') : tr;
  const rate  = +tr.querySelector('.rateA').value  || 0;
  const rooms = +tr.querySelector('.roomsA').value || 0;
  const n     = +tr.querySelector('.nightsA').value|| 0;
  tr.querySelector('.accAmt').value = (rate * rooms * n).toFixed(2);
  calcAcc();
}

function calcAcc() {
  let t = 0;
  document.querySelectorAll('.accAmt').forEach(i => t += +i.value || 0);
  document.getElementById('grandAccTotal').value = t.toFixed(2);
  updateGrandTotal?.(); // safe call if exists
}


/* ================================================================
   MISC
================================================================ */
const defaultMiscParticulars=[
  "Excess Baggage","Airport Tax","Terminal Fee","Contingency Fund","Others, Pls. Specify:"
];
function renderMiscTable(rows){
  if(!rows.length)rows=defaultMiscParticulars.map(p=>({misc_particulars:p,misc_pax:'',misc_amount:''}));

  const html=rows.map((r,i)=>`
    <tr>
      <td><input type="text"   class="form-control no-border" part name="particulars[]" value="${r.misc_particulars??''}"></td>
      <td><input type="number" class="form-control no-border miscPax" name="miscPax[]" value="${r.misc_pax??''}"></td>
      <td><input type="number" class="form-control no-border miscAmt" name="miscAmount[]" value="${r.misc_amount??''}"></td>
      ${i===0?`<td rowspan="${rows.length}"><input id="grandMiscTotal" class="form-control no-border" name="miscTotal[]" readonly></td>`:''}
    </tr>`).join('');
  miscBody.innerHTML=html;

  miscBody.querySelectorAll('.miscPax,.miscAmt').forEach(i=>i.addEventListener('input',calcMisc));
  calcMisc();
}
function calcMisc(){
  let t=0;
  miscBody.querySelectorAll('tr').forEach(tr=>{
    const pax=+tr.querySelector('.miscPax').value||0;
    const amt=+tr.querySelector('.miscAmt').value||0;
    t+=pax*amt;
  });
  document.getElementById('grandMiscTotal').value=t.toFixed(2);
  updateGrandTotal();
}

/* ================================================================
   MASTER GRAND TOTAL
================================================================ */
function updateGrandTotal(){
  const per  = +document.getElementById('grandPerdiem')?.value     ||0;
  const tra  = +document.getElementById('grandTranspoTotal')?.value||0;
  const acc  = +document.getElementById('grandAccTotal')?.value    ||0;
  const misc = +document.getElementById('grandMiscTotal')?.value   ||0;

  const grand = per+tra+acc+misc;
  document.getElementById('grandTotal').value = grand.toFixed(2);

  const expensesApprovalField = document.getElementById('Expenses_approval');
  if (expensesApprovalField) {
    expensesApprovalField.value = grand.toFixed(2);

    // Trigger input so your margin auto-recalculates
    expensesApprovalField.dispatchEvent(new Event('input'));
  }
}



$(document).ready(function () {

  $('#updateRequest').on('click', function () {

    const hash = $('#cashRequestHash').val();   // or hidden <input>
    const cashReqId = $('#cashRequestIDValue').val();   // or hidden <input>

const perdiemItems = [];
$('#perDiemBody tr').each(function () {
  let currency = $(this).find('input[name="perdiem[][currency]"]').val();
  let rate     = $(this).find('input[name="perdiem[][rate]"]').val();
  let days     = $(this).find('input[name="perdiem[][days]"]').val();
  let pax      = $(this).find('input[name="perdiem[][pax]"]').val();
  let total    = $(this).find('input[name="perdiemTotal[]"]').val();

  if (currency || rate || days || pax || total) {
    perdiemItems.push({ currency, rate, days, pax, total });
  }
});

const transpoItems = [];
 $('#transpoBody tr').each(function () {
      let grandTotal = $('#grandTranspoTotal').val();
      let date = $(this).find('input[name="transpo[][date]"]').val();
      let itemDesc = $(this).find('input[name="transpo[][description]"]').val();
      let from = $(this).find('input[name="transpo[][from]"]').val();
      let to = $(this).find('input[name="transpo[][to]"]').val();
      let amount = $(this).find('input[name="transpo[][amount]"]').val();
      let total = (transpoItems.length === 0) ? grandTotal : null;

      if (date || itemDesc || from || to || amount) {
      transpoItems.push({ date, itemDesc, from, to, amount, total });
    }
    });

const accData = [];
$('#accBody tr').each(function () {
      let grandAccTotal = $('#grandAccTotal').val();
      let hotel = $(this).find('input[name="accommodation[][hotel]"]').val();
      let dailyRate = $(this).find('input[name="accommodation[][rate]"]').val();
      let rooms = $(this).find('input[name="accommodation[][rooms]"]').val();
      let nights = $(this).find('input[name="accommodation[][nights]"]').val();
      let amount = $(this).find('input[name="accommodation[][amount]"]').val();
      let total = (accData.length === 0) ? grandAccTotal : null;

      if (hotel || dailyRate || rooms || nights || amount) {
      accData.push({ hotel, rate: dailyRate, rooms, nights, amount, total });
    }
    });

const miscData = [];
$('#miscBody tr').each(function () {
       let grandMiscTotal = $('#grandMiscTotal').val();
      let particular = $(this).find('input[name="particulars[]"]').val();
      let pax = $(this).find('input[name="miscPax[]"]').val();
      let amount = $(this).find('input[name="miscAmount[]"]').val();
      let total = (miscData.length === 0) ? grandMiscTotal : null;

      if (particular || pax || amount) {
      miscData.push({ particular, pax, amount, total });
    }
    });

    const formData = {
      projRefID   : cashReqId,
      hash        : hash,        
      status      : 'For Approval',
      grandTotal  : $('#grandTotal').val(),
      projectName : $('#Project_approval').val(),
      requestedby_approval: $('#requestedby_approval').val(),
      requestedby_email: $('#requestedByEmail').val(),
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

      perdiem     : perdiemItems,
      transpo     : transpoItems,
      accommodation: accData,
      miscFee     : miscData
    };

    Swal.fire({
      title: 'Update & submit for approval?',
      text : 'The request will be locked once submitted.',
      icon : 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, submit',
      reverseButtons: true
    }).then((result) => {

      if (!result.isConfirmed) return Swal.fire('Cancelled', '', 'info');

      $('#updateRequest').prop('disabled', true);
      $('#loading-spinner').show();

       $.ajax({
        url   : `/cash-advance/request/update/${hash}`,
        type  : 'PUT',
        data  : formData,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (resp) {
          $('#loading-spinner').hide();

          Swal.fire({
            title: 'Success',
            text: resp.message || 'Request updated!',
            icon: 'success'
          }).then(() => {
            location.reload(); // <- this reloads the page
          });
        },
        error: function (xhr) {
          $('#loading-spinner').hide();
          Swal.fire('Error', 'Update failed. Please try again.', 'error');
          console.error(xhr.responseJSON || xhr.responseText);
          $('#updateRequest').prop('disabled', false);
        }
      });

    });
  });

});

document.getElementById('back').addEventListener('click', function () {
  window.close();

  setTimeout(() => {
      if (!window.closed) {
          if (document.referrer && document.referrer !== window.location.href) {
              history.back();
          } else {
              window.location.href = '/tab-isupport-service/implementation'; // fallback URL
          }
      }
  }, 200);
});