/* AJAX tracking using the REST API. */
const trackForm = document.getElementById('track-form');
const output = document.getElementById('track-result');

function node(tag, text, className) {
  const n = document.createElement(tag);
  if (text) n.textContent = text;
  if (className) n.className = className;
  return n;
}

async function track(id) {
  output.replaceChildren(node('p', 'Searching…'));
  try {
    const response = await fetch(document.body.dataset.base + '/api/track.php?id=' + encodeURIComponent(id));
    const json = await response.json();
    if (!json.success) {
      output.replaceChildren(node('div', json.message, 'alert error'));
      return;
    }
    const s = json.shipment;
    const list = node('ol', '', 'timeline');
    json.timeline.forEach(step => {
      const item = node('li', '', step.done ? 'done' : '');
      item.append(node('strong', step.status));
      if (step.time) item.append(node('div', [step.time, step.location, step.note].filter(Boolean).join(' · ')));
      list.append(item);
    });
    const card = node('article', '', 'card rise');
    card.append(
      node('h2', s.tracking_id),
      node('p', `${s.origin} → ${s.destination}`),
      node('p', `${s.quantity} × ${s.container} · Current status: ${s.status}`, 'muted'),
      list
    );
    output.replaceChildren(card);
  } catch (error) {
    output.replaceChildren(node('div', 'Could not reach the server.', 'alert error'));
  }
}

trackForm.addEventListener('submit', event => {
  event.preventDefault();
  if (validateForm(trackForm)) track(trackForm.elements.id.value.trim().toUpperCase());
});
if (trackForm.elements.id.value) track(trackForm.elements.id.value.trim().toUpperCase());
