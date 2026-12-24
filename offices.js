/* Office buttons move the map; geolocation finds the nearest office. */
const map = document.getElementById('office-map');
const offices = [...document.querySelectorAll('[data-lat]')];
const status = document.getElementById('geo-status');

function show(card) {
  map.src = `https://www.google.com/maps?q=${card.dataset.lat},${card.dataset.lng}&z=11&output=embed`;
}
offices.forEach(card => card.querySelector('button').addEventListener('click', () => show(card)));

function km(lat1, lon1, lat2, lon2) {
  const rad = d => d * Math.PI / 180;
  const h = Math.sin(rad(lat2 - lat1) / 2) ** 2 +
    Math.cos(rad(lat1)) * Math.cos(rad(lat2)) * Math.sin(rad(lon2 - lon1) / 2) ** 2;
  return 12742 * Math.asin(Math.sqrt(h));
}

document.getElementById('nearest-btn').addEventListener('click', () => {
  if (!navigator.geolocation) {
    status.textContent = 'Your browser does not support geolocation.';
    return;
  }
  status.textContent = 'Finding your location…';
  navigator.geolocation.getCurrentPosition(position => {
    const { latitude, longitude } = position.coords;
    const distance = c => km(latitude, longitude, Number(c.dataset.lat), Number(c.dataset.lng));
    const nearest = offices.reduce((a, b) => distance(a) < distance(b) ? a : b);
    status.textContent = `Nearest office: ${nearest.querySelector('h3').textContent}, about ${Math.round(distance(nearest))} km away.`;
    show(nearest);
  }, () => { status.textContent = 'Location was not shared. Pick an office from the list.'; });
});
