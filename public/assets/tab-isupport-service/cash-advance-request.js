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

const perDiemItems = [
  {
    currency: 'Domestic - PESO',
    rate: '',
    days: '', // Default value for days (you can adjust this)
    pax: '',
    total: ''
  }
];

const perdiemtbody = document.querySelector("#perDiemBody");

// Loop through per diem items to generate table rows dynamically
perDiemItems.forEach(item => {
  const row = document.createElement("tr");

  // Create the row content
  row.innerHTML = `
  <td><input type="text" class="form-control no-border" name="Currency[]" value="${item.currency}"></td>
  <td><input type="text" class="form-control no-border" name="Rate[]" value="${item.rate}"></td>
  <td><input type="text" class="form-control no-border" name="days[]" value="${item.days}"></td>
  <td><input type="text" class="form-control no-border" name="pax[]" value="${item.pax}"></td>
  <td><input type="text" class="form-control no-border" name="total[]" value="${item.total}" readonly></td>
`;

  // Append the row to the table body
  perdiemtbody.appendChild(row);
});


  const transpoItems = [
    { date: "", itemDesc: "", from: "", to: "", amount: "", total: "" },
    { date: "", itemDesc: "", from: "", to: "", amount: "", total: "" },
    { date: "", itemDesc: "", from: "", to: "", amount: "", total: "" },
    { date: "", itemDesc: "", from: "", to: "", amount: "", total: "" },
  ];
  
  const transpoBody = document.getElementById("transpoBody");

  transpoItems.forEach((item, index) => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td><input type="date" class="form-control no-border" name="Date[]"></td>
      <td><input type="text" class="form-control no-border" name="itemDesc[]" value="${item.itemDesc}"></td>
      <td><input type="text" class="form-control no-border" name="From[]"></td>
      <td><input type="text" class="form-control no-border" name="To[]"></td>
      <td><input type="text" class="form-control no-border" name="transAmount[]"></td>
      ${index === 0 ? `<td rowspan="${transpoItems.length}">
        <input type="text" class="form-control no-border" name="transpoTotal[]" readonly >
      </td>` : ''}
    `;
    transpoBody.appendChild(row);
  })
  
  const accItems = [
    { hotel: "", rate: "", rooms: "", nights: "", amount: "", total: "" },
    { hotel: "", rate: "", rooms: "", nights: "", amount: "", total: "" },
    { hotel: "", rate: "", rooms: "", nights: "", amount: "", total: "" }
  ];
  
  const accBody = document.getElementById("accBody");
  
  accItems.forEach((item, index) => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td><input type="text" class="form-control no-border" name="Hotel[]" value="${item.hotel}"></td>
      <td><input type="text" class="form-control no-border" name="DailyRate[]" value="${item.rate}"></td>
      <td><input type="text" class="form-control no-border" name="rooms[]" value="${item.rooms}"></td>
      <td><input type="text" class="form-control no-border" name="nights[]" value="${item.nights}"></td>
      <td><input type="text" class="form-control no-border" name="accAmount[]" value="${item.amount}"></td>
      ${index === 0 ? `<td rowspan="${accItems.length}"> 
        <input type="text" class="form-control no-border" name="accTotal[]" value="${item.total}" readonly>
      </td>` : ''}
    `;
    accBody.appendChild(row);
  });
  
  
  const particulars = [
    "Excess Baggage",
    "Airport Tax",
    "Terminal Fee",
    "Contingency Fund",
    "Others, Pls. Specify:"
  ];
  
  const tbody = document.getElementById("miscBody");
  
  particulars.forEach((item, index) => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td><input type="text" class="form-control no-border" name="particulars[]" value="${item}" ></td>
      <td><input type="text" class="form-control no-border" name="miscPax[]"></td>
      <td><input type="text" class="form-control no-border" name="miscAmount[]"></td>
      ${index === 0 ? `<td rowspan="${particulars.length}" >
        <input type="text" class="form-control no-border miscTotal" name="miscTotal[]" readonly>
      </td>` : ''}
    `;
    tbody.appendChild(row);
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

