/* AJAX + JSON: show the estimate without reloading the page. */
const quoteForm = document.getElementById('quote-form');
const result = document.getElementById('quote-result');
const rupees = n => '₹' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2 });

function el(tag, text, className) {
  const node = document.createElement(tag);
  if (text !== undefined) node.textContent = text;
  if (className) node.className = className;
  return node;
}

document.getElementById('estimate-btn').addEventListener('click', async () => {
  if (!validateForm(quoteForm)) return;
  const data = new FormData(quoteForm);
  const payload = Object.fromEntries(data);
  payload.addons = data.getAll('addons[]');
  delete payload.csrf;
  result.replaceChildren(el('p', 'Calculating…'));
  try {
    const response = await fetch(document.body.dataset.base + '/api/quote.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const json = await response.json();
    if (!json.success) {
      result.replaceChildren(...json.errors.map(m => el('div', m, 'alert error')));
      return;
    }
    const q = json.quote;
    const table = el('table');
    Object.entries(q.breakdown).forEach(([label, amount]) => {
      const row = table.insertRow();
      row.insertCell().textContent = label;
      row.insertCell().textContent = rupees(amount);
    });
    const totalRow = table.insertRow();
    totalRow.className = 'total';
    totalRow.insertCell().textContent = 'Estimated total';
    totalRow.insertCell().textContent = rupees(q.total);
    result.replaceChildren(
      el('h3', q.origin + ' → ' + q.destination),
      el('p', `About ${q.distance_nm.toLocaleString('en-IN')} nautical miles, ${q.transit_days} days in transit.`, 'muted'),
      table
    );
  } catch (error) {
    result.replaceChildren(el('div', 'Could not reach the server. Please try again.', 'alert error'));
  }
});
