# Project requirements

**Problem:** customers need one place to price, book and follow cargo shipments.

**Users:** visitor, registered customer, admin.

## Functional
| Visitor | Customer | Admin |
|---|---|---|
| View services, ports, schedules | Book from a quote | Manage users and roles |
| Get a quote | View invoices and status | Update tracking |
| Track by ID | Upload documents, cancel | Edit ports, rates, schedules |
| Send an enquiry, register | Edit profile | Read enquiries |

## Non-functional
Responsive (mobile, tablet, desktop), secure (hashing, prepared statements, CSRF, escaping), easy to use.

## Software
XAMPP (Apache, PHP 8.1+, MySQL/MariaDB), a modern browser, a code editor.

## Syllabus checklist
| Guideline | Where |
|---|---|
| Wireframes | docs/wireframes.md |
| Login and Register | login.php, register.php |
| External CSS | assets/css/style.css |
| Internal CSS | about.php, includes/auth_style.php |
| Inline CSS | index.php, contact.php, quote.php |
| Landing and Home | index.php, home.php |
| Media queries | style.css |
| Parallax | `.hero`, `.parallax` (desktop widths) |
| Maps and geolocation | ports.php, contact.php, assets/js/offices.js |
| Video tag | index.php |
| HTML5 and JavaScript validation | forms, assets/js/main.js |
| PHP validation | every POST handler |
| Cookies and sessions | classes/User.php, includes/init.php |
| File upload | booking.php |
| AJAX and JSON | assets/js/quote.js, track.js |
| OOP PHP | classes/ |
| MySQL create, read, update, delete | admin/, includes/crud.php |
| REST API | api/ |
| Web hosting | docs/hosting.md |
