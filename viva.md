# Likely viva questions

**GET vs POST?** GET puts data in the URL and is for reading (tracking, search). POST sends it in the body and is for changes.

**Session vs cookie?** Session data stays on the server; the browser keeps only its ID. The remember-me cookie holds a random token, and the database keeps only its hash.

**How are passwords stored?** `password_hash()` creates a salted hash; `password_verify()` checks it.

**How is SQL injection prevented?** PDO prepared statements keep data separate from the query.

**What is XSS?** Script injected into a page. All output goes through `e()`, which uses `htmlspecialchars`.

**What is CSRF?** Another site submitting a form as you. Each form carries a secret token that the server checks.

**Why validate three times?** HTML5 and JavaScript help the user; only PHP validation can be trusted.

**What is AJAX?** Fetching data without reloading the page. `quote.js` uses `fetch()` with JSON.

**What is a REST API?** URLs that answer HTTP methods with data: `api/track.php` (GET), `api/quote.php` (POST).

**What makes the site responsive?** Viewport meta tag, Flexbox, Grid and media queries at 700px and 1025px.

**How does parallax work?** `background-attachment: fixed` keeps the image still while content scrolls.

**How is the price calculated?** (base price + rate per nautical mile x distance) x quantity, plus weight handling, add-ons and 5% GST. These are sample figures.

**How is distance found?** Haversine formula on port coordinates, multiplied by 1.3 to approximate a sea route.

**Where is OOP used?** `Database` (single shared connection), `User` and `Quote`.

**Why is there a foreign key from bookings to quotes?** It keeps the price tied to the booking and prevents orphan records.
