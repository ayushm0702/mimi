<?php
/** Freight quote calculation, shared by the quote page and the REST API. */
class Quote
{
    public function __construct(private Database $db) {}

    /** Great-circle distance in nautical miles (haversine) x 1.3 to approximate sea routes. */
    public static function distance(array $a, array $b): int
    {
        $dLat = deg2rad($b['latitude'] - $a['latitude']);
        $dLng = deg2rad($b['longitude'] - $a['longitude']);
        $h = sin($dLat / 2) ** 2
           + cos(deg2rad($a['latitude'])) * cos(deg2rad($b['latitude'])) * sin($dLng / 2) ** 2;
        return (int) round(2 * 3440 * asin(min(1, sqrt($h))) * 1.3);
    }

    /** Returns [quote|null, errors[]]. Input weight is the TOTAL weight in kg. */
    public function calculate(array $in): array
    {
        $errors   = [];
        $origin   = (int) input($in, 'origin');
        $dest     = (int) input($in, 'destination');
        $typeId   = (int) input($in, 'container_type');
        $quantity = filter_var(input($in, 'quantity'), FILTER_VALIDATE_INT);
        $weight   = filter_var(input($in, 'weight'), FILTER_VALIDATE_FLOAT);
        $addons   = array_values(array_intersect(array_keys(ADDONS), (array) ($in['addons'] ?? [])));

        $o = $this->db->one('SELECT * FROM ports WHERE id = ?', [$origin]);
        $d = $this->db->one('SELECT * FROM ports WHERE id = ?', [$dest]);
        $c = $this->db->one(
            'SELECT c.*, r.base_price, r.per_nm, r.per_tonne FROM container_types c
             JOIN rates r ON r.container_type_id = c.id WHERE c.id = ?',
            [$typeId]
        );

        if (!$o) $errors[] = 'Choose a valid origin port.';
        if (!$d) $errors[] = 'Choose a valid destination port.';
        if ($o && $d && $origin === $dest) $errors[] = 'Origin and destination ports must be different.';
        if (!$c) $errors[] = 'Choose a valid container type.';
        if ($quantity === false || $quantity < 1 || $quantity > 50) $errors[] = 'Quantity must be from 1 to 50.';
        if ($weight === false || $weight <= 0) {
            $errors[] = 'Enter a weight greater than zero.';
        } elseif ($c && $quantity && $weight > $c['max_payload_kg'] * $quantity) {
            $errors[] = 'Weight exceeds the limit of ' . number_format($c['max_payload_kg'] * $quantity) . ' kg.';
        }
        if ($errors) {
            return [null, $errors];
        }

        $nm      = self::distance($o, $d);
        $freight = round(($c['base_price'] + $c['per_nm'] * $nm) * $quantity, 2);
        $handling = round($c['per_tonne'] * $weight / 1000, 2);
        $lines = ['Ocean freight' => $freight, 'Weight handling' => $handling];
        foreach ($addons as $key) {
            $a = ADDONS[$key];
            $lines[$a['label']] = $a['type'] === 'percent'
                ? round($freight * $a['value'] / 100, 2)
                : (float) $a['value'];
        }
        $lines['GST (' . GST_PERCENT . '%)'] = round(array_sum($lines) * GST_PERCENT / 100, 2);

        return [[
            'origin_port_id'      => $origin,
            'destination_port_id' => $dest,
            'container_type_id'   => $typeId,
            'quantity'            => $quantity,
            'weight_kg'           => $weight,
            'addons'              => implode(',', $addons),
            'origin'              => $o['name'],
            'destination'         => $d['name'],
            'container'           => $c['name'],
            'distance_nm'         => $nm,
            'transit_days'        => max(2, (int) ceil($nm / 360) + 2),
            'breakdown'           => $lines,
            'total'               => round(array_sum($lines), 2),
        ], []];
    }

    public function save(array $q, ?int $userId): int
    {
        $this->db->run(
            'INSERT INTO quotes (user_id, origin_port_id, destination_port_id, container_type_id,
             quantity, weight_kg, addons, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [$userId, $q['origin_port_id'], $q['destination_port_id'], $q['container_type_id'],
             $q['quantity'], $q['weight_kg'], $q['addons'], $q['total']]
        );
        return $this->db->lastId();
    }
}
