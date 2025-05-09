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
    miscTotalInput.value = formatNumber(total); // show the total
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
    grandTotalField.value = grandTotal.toLocaleString(undefined, {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }
}

