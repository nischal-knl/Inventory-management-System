document.addEventListener('DOMContentLoaded', () => {
  const originalData = parseTable();

  function quickSort(arr, key, order = 'desc') {
    if (arr.length <= 1) return arr;
    const pivot = arr[arr.length - 1];
    const left = [];
    const right = [];

    for (let i = 0; i < arr.length - 1; i++) {
      let compareResult;
      if (typeof arr[i][key] === 'string' && typeof pivot[key] === 'string') {
        compareResult = arr[i][key].localeCompare(pivot[key], undefined, { sensitivity: 'base' });
      } else {
        compareResult = arr[i][key] - pivot[key];
      }

      if (order === 'desc') {
        if (typeof compareResult === 'number') {
          if (compareResult >= 0) left.push(arr[i]);
          else right.push(arr[i]);
        } else {
          if (compareResult >= 0) left.push(arr[i]);
          else right.push(arr[i]);
        }
      } else {
        if (typeof compareResult === 'number') {
          if (compareResult <= 0) left.push(arr[i]);
          else right.push(arr[i]);
        } else {
          if (compareResult <= 0) left.push(arr[i]);
          else right.push(arr[i]);
        }
      }
    }
    return [...quickSort(left, key, order), pivot, ...quickSort(right, key, order)];
  }


  function parseTable() {
    const rows = Array.from(document.querySelectorAll('#salesTable tbody tr'));
    return rows.map(row => {
      const cells = row.cells;
      return {
        row,
        name: cells[1].innerText.trim(),
        category: cells[2].innerText.trim(),
        sold: parseInt(cells[3].innerText.trim()) || 0,
        earnings: parseFloat(cells[4].innerText.replace(/,/g, '').trim()) || 0,
      };
    });
  }

  function renderSortedTable(sortedData) {
    const tbody = document.querySelector('#salesTable tbody');
    tbody.innerHTML = '';
    sortedData.forEach((item, index) => {
      item.row.cells[0].innerText = index + 1; // SN update
      tbody.appendChild(item.row);
    });
  }

  function sortSalesData(criteria) {
    if (criteria === 'default') {
      // Render original order (as on page load)
      renderSortedTable(originalData);
      return;
    }

    let key, order;
    switch (criteria) {
      case 'mostSold':
        key = 'sold';
        order = 'desc';
        break;
      case 'leastSold':
        key = 'sold';
        order = 'asc';
        break;
      case 'highestEarning':
        key = 'earnings';
        order = 'desc';
        break;
      case 'lowestEarning':
        key = 'earnings';
        order = 'asc';
        break;
      default:
        return;
    }

    // Parse current table rows
    const data = parseTable();
    // Sort with quickSort by key and order
    const sorted = quickSort(data, key, order);
    renderSortedTable(sorted);
  }

  // Attach listener to dropdown
  const sortDropdown = document.getElementById('sort');
  sortDropdown.addEventListener('change', function () {
    sortSalesData(this.value);
  });

  // Initial sort by "default" on page load (original order)
  sortSalesData('default');
});
