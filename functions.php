<?php
/** Escape output to prevent XSS. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Read one text field safely (arrays sent by a user become ''). */
function input(array $source, string $key): string
{
    return isset($source[$key]) && is_scalar($source[$key]) ? trim((string) $source[$key]) : '';
}

function url(string $path = ''): string
{
    return BASE . '/' . $path;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function money(float|string $amount): string
{
    return '₹' . number_format((float) $amount, 2);
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

/** Call at the top of every POST handler. */
function csrf_check(): void
{
    if (!hash_equals(csrf_token(), input($_POST, 'csrf'))) {
        http_response_code(403);
        exit('Your form expired. Go back, refresh the page and try again.');
    }
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'][] = [$type, $message];
}

function require_login(): array
{
    global $currentUser;
    if (!$currentUser) {
        flash('Please log in to continue.', 'error');
        $_SESSION['return_to'] = substr($_SERVER['REQUEST_URI'], strlen(BASE) + 1);
        redirect('login.php');
    }
    return $currentUser;
}

function require_admin(): array
{
    $user = require_login();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Access denied: admin only.');
    }
    return $user;
}

function errors_box(array $errors): void
{
    foreach ($errors as $error) {
        echo '<div class="alert error" role="alert">' . e($error) . '</div>';
    }
}

/** Build <option> tags from rows. */
function options(array $rows, mixed $selected, string $label = 'name'): string
{
    $html = '<option value="">Select…</option>';
    foreach ($rows as $r) {
        $sel = (string) $r['id'] === (string) $selected ? ' selected' : '';
        $html .= '<option value="' . e($r['id']) . '"' . $sel . '>' . e($r[$label]) . '</option>';
    }
    return $html;
}

function port_list(): array
{
    return Database::get()->all("SELECT id, CONCAT(name, ', ', country) AS name FROM ports ORDER BY country <> 'India', name");
}

function icon(string $name): string
{
    $paths = [
        'ship'   => '<path d="M3 14l9-3 9 3-2 5H5zM6 13V8h12v5M9 8V4h6v4M2 21c2 0 2-1 4-1s2 1 4 1 2-1 4-1 2 1 4 1 2-1 4-1"/>',
        'box'    => '<path d="M3 7l9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4M12 11v10"/>',
        'snow'   => '<path d="M12 2v20M4 7l16 10M4 17L20 7M9 3l3 3 3-3M9 21l3-3 3 3"/>',
        'warn'   => '<path d="M12 3l10 18H2zM12 10v5M12 18h.01"/>',
        'crane'  => '<path d="M5 21V4h14M5 9l6-5M17 4v8M14 12h6v5h-6zM2 21h9"/>',
        'truck'  => '<path d="M2 6h11v11H2zM13 10h5l4 4v3h-9M6 20a2 2 0 100-4 2 2 0 000 4zM17 20a2 2 0 100-4 2 2 0 000 4z"/>',
        'doc'    => '<path d="M6 2h9l4 4v16H6zM14 2v5h5M9 12h7M9 16h7"/>',
        'home'   => '<path d="M3 11l9-8 9 8M5 10v11h14V10M9 21v-7h6v7"/>',
        'shield' => '<path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5zM8 12l3 3 5-6"/>',
        'store'  => '<path d="M3 21V9l9-6 9 6v12M7 21v-8h10v8M7 17h10"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">' . ($paths[$name] ?? $paths['box']) . '</svg>';
}

function services(): array
{
    return [
        ['ship',   'Full Container Load (FCL)', 'A whole container for your cargo alone, sealed at origin and opened at destination.'],
        ['box',    'Less than Container Load (LCL)', 'Share container space and pay only for what you ship.'],
        ['snow',   'Refrigerated Cargo', 'Temperature-controlled reefers for food, pharma and other perishables.'],
        ['warn',   'Dangerous Goods', 'Declared, documented and segregated handling of hazardous cargo.'],
        ['crane',  'Out-of-Gauge & Project Cargo', 'Flat racks and open tops for oversized machinery and project shipments.'],
        ['crane',  'Break Bulk', 'Loose, heavy or individually packed cargo that does not fit a container.'],
        ['truck',  'Inland & Intermodal Transport', 'Road and rail connections between ports, depots and factories.'],
        ['doc',    'Customs Clearance', 'Help with import and export filings, duties and inspections.'],
        ['store',  'Warehousing', 'Secure storage, consolidation and distribution near major ports.'],
        ['home',   'Door-to-Door Delivery', 'One booking from your premises to the consignee’s door.'],
        ['shield', 'Marine Cargo Insurance', 'Cover against loss or damage while your goods are in transit.'],
        ['doc',    'Bill of Lading & Documentation', 'Shipping documents prepared and tracked with your booking.'],
    ];
}
