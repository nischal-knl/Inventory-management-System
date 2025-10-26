document.getElementById('downloadPDF').addEventListener('click', () => {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  // Get the date range from your form inputs
  const fromDate = document.getElementById('from').value;
  const toDate = document.getElementById('to').value;
  const dateRangeText = fromDate && toDate
    ? `Sales Report from ${fromDate} to ${toDate}`
    : 'Sales Report (All Dates)';

  // Add date range text at top
  doc.setFontSize(14);
  doc.text(dateRangeText, 10, 10);

  // Collect table headers
  const headers = [];
  document.querySelectorAll('#salesTable thead th').forEach(th => {
    headers.push(th.innerText);
  });

  // Collect table data
  const data = [];
  document.querySelectorAll('#salesTable tbody tr').forEach(tr => {
    const rowData = [];
    tr.querySelectorAll('td').forEach(td => {
      rowData.push(td.innerText);
    });
    data.push(rowData);
  });

  // Add some space below the title before the table
  doc.autoTable({
    head: [headers],
    body: data,
    startY: 20,  // start after date range text
    styles: { fontSize: 10 },
    headStyles: { fillColor: [41, 128, 185] },
  });

  doc.save('sales_report.pdf');
});
