<?php
/**
 * Weather Forecast Web App
 * HTML + CSS + PHP (+ ektu JS animation er jonno)
 * Data source: Open-Meteo (free, API key lage na)
 */

const DEFAULT_NAME    = 'Dhaka';
const DEFAULT_COUNTRY = 'Bangladesh';
const DEFAULT_LAT     = 23.8103;
const DEFAULT_LON     = 90.4125;
const CACHE_TTL       = 600; // 10 minute cache

// Bangladesh er 64 ta zela (division onujayi)
$QUICK_CITIES = [
    // Dhaka division
    ['div' => 'Dhaka', 'name' => 'Dhaka', 'lat' => 23.8103, 'lon' => 90.4125],
    ['div' => 'Dhaka', 'name' => 'Faridpur', 'lat' => 23.607, 'lon' => 89.8429],
    ['div' => 'Dhaka', 'name' => 'Gazipur', 'lat' => 24.0023, 'lon' => 90.4264],
    ['div' => 'Dhaka', 'name' => 'Gopalganj', 'lat' => 23.005, 'lon' => 89.8266],
    ['div' => 'Dhaka', 'name' => 'Kishoreganj', 'lat' => 24.426, 'lon' => 90.7766],
    ['div' => 'Dhaka', 'name' => 'Madaripur', 'lat' => 23.1641, 'lon' => 90.1896],
    ['div' => 'Dhaka', 'name' => 'Manikganj', 'lat' => 23.8617, 'lon' => 90.0003],
    ['div' => 'Dhaka', 'name' => 'Munshiganj', 'lat' => 23.5422, 'lon' => 90.5305],
    ['div' => 'Dhaka', 'name' => 'Narayanganj', 'lat' => 23.6238, 'lon' => 90.5],
    ['div' => 'Dhaka', 'name' => 'Narsingdi', 'lat' => 23.9322, 'lon' => 90.7151],
    ['div' => 'Dhaka', 'name' => 'Rajbari', 'lat' => 23.7574, 'lon' => 89.6445],
    ['div' => 'Dhaka', 'name' => 'Shariatpur', 'lat' => 23.2423, 'lon' => 90.4348],
    ['div' => 'Dhaka', 'name' => 'Tangail', 'lat' => 24.2513, 'lon' => 89.9167],
    // Chattogram division
    ['div' => 'Chattogram', 'name' => 'Chattogram', 'lat' => 22.3569, 'lon' => 91.7832],
    ['div' => 'Chattogram', 'name' => 'Bandarban', 'lat' => 22.1953, 'lon' => 92.2184],
    ['div' => 'Chattogram', 'name' => 'Brahmanbaria', 'lat' => 23.9608, 'lon' => 91.1115],
    ['div' => 'Chattogram', 'name' => 'Chandpur', 'lat' => 23.2333, 'lon' => 90.6713],
    ['div' => 'Chattogram', 'name' => 'Cumilla', 'lat' => 23.4607, 'lon' => 91.1809],
    ['div' => 'Chattogram', 'name' => "Cox's Bazar", 'lat' => 21.4272, 'lon' => 92.0058],
    ['div' => 'Chattogram', 'name' => 'Feni', 'lat' => 23.0159, 'lon' => 91.3976],
    ['div' => 'Chattogram', 'name' => 'Khagrachhari', 'lat' => 23.1193, 'lon' => 91.9847],
    ['div' => 'Chattogram', 'name' => 'Lakshmipur', 'lat' => 22.9425, 'lon' => 90.8412],
    ['div' => 'Chattogram', 'name' => 'Noakhali', 'lat' => 22.8696, 'lon' => 91.0995],
    ['div' => 'Chattogram', 'name' => 'Rangamati', 'lat' => 22.7324, 'lon' => 92.2985],
    // Rajshahi division
    ['div' => 'Rajshahi', 'name' => 'Rajshahi', 'lat' => 24.3745, 'lon' => 88.6042],
    ['div' => 'Rajshahi', 'name' => 'Bogura', 'lat' => 24.8465, 'lon' => 89.3773],
    ['div' => 'Rajshahi', 'name' => 'Joypurhat', 'lat' => 25.0968, 'lon' => 89.0227],
    ['div' => 'Rajshahi', 'name' => 'Naogaon', 'lat' => 24.7936, 'lon' => 88.9318],
    ['div' => 'Rajshahi', 'name' => 'Natore', 'lat' => 24.4206, 'lon' => 89.0],
    ['div' => 'Rajshahi', 'name' => 'Chapainawabganj', 'lat' => 24.5965, 'lon' => 88.2775],
    ['div' => 'Rajshahi', 'name' => 'Pabna', 'lat' => 24.0064, 'lon' => 89.2372],
    ['div' => 'Rajshahi', 'name' => 'Sirajganj', 'lat' => 24.4534, 'lon' => 89.7006],
    // Khulna division
    ['div' => 'Khulna', 'name' => 'Khulna', 'lat' => 22.8456, 'lon' => 89.5403],
    ['div' => 'Khulna', 'name' => 'Bagerhat', 'lat' => 22.6602, 'lon' => 89.7856],
    ['div' => 'Khulna', 'name' => 'Chuadanga', 'lat' => 23.6401, 'lon' => 88.8418],
    ['div' => 'Khulna', 'name' => 'Jashore', 'lat' => 23.1664, 'lon' => 89.2081],
    ['div' => 'Khulna', 'name' => 'Jhenaidah', 'lat' => 23.5448, 'lon' => 89.1539],
    ['div' => 'Khulna', 'name' => 'Kushtia', 'lat' => 23.9013, 'lon' => 89.1205],
    ['div' => 'Khulna', 'name' => 'Magura', 'lat' => 23.4855, 'lon' => 89.4199],
    ['div' => 'Khulna', 'name' => 'Meherpur', 'lat' => 23.7622, 'lon' => 88.6318],
    ['div' => 'Khulna', 'name' => 'Narail', 'lat' => 23.1725, 'lon' => 89.5126],
    ['div' => 'Khulna', 'name' => 'Satkhira', 'lat' => 22.7185, 'lon' => 89.0705],
    // Barishal division
    ['div' => 'Barishal', 'name' => 'Barishal', 'lat' => 22.701, 'lon' => 90.3535],
    ['div' => 'Barishal', 'name' => 'Barguna', 'lat' => 22.0953, 'lon' => 90.1121],
    ['div' => 'Barishal', 'name' => 'Bhola', 'lat' => 22.6859, 'lon' => 90.6482],
    ['div' => 'Barishal', 'name' => 'Jhalokati', 'lat' => 22.6406, 'lon' => 90.1987],
    ['div' => 'Barishal', 'name' => 'Patuakhali', 'lat' => 22.3596, 'lon' => 90.3298],
    ['div' => 'Barishal', 'name' => 'Pirojpur', 'lat' => 22.5841, 'lon' => 89.972],
    // Sylhet division
    ['div' => 'Sylhet', 'name' => 'Sylhet', 'lat' => 24.8949, 'lon' => 91.8687],
    ['div' => 'Sylhet', 'name' => 'Habiganj', 'lat' => 24.3745, 'lon' => 91.4156],
    ['div' => 'Sylhet', 'name' => 'Moulvibazar', 'lat' => 24.4829, 'lon' => 91.7774],
    ['div' => 'Sylhet', 'name' => 'Sunamganj', 'lat' => 25.0658, 'lon' => 91.4073],
    // Rangpur division
    ['div' => 'Rangpur', 'name' => 'Rangpur', 'lat' => 25.7439, 'lon' => 89.2752],
    ['div' => 'Rangpur', 'name' => 'Dinajpur', 'lat' => 25.6217, 'lon' => 88.6354],
    ['div' => 'Rangpur', 'name' => 'Gaibandha', 'lat' => 25.3288, 'lon' => 89.543],
    ['div' => 'Rangpur', 'name' => 'Kurigram', 'lat' => 25.8054, 'lon' => 89.6361],
    ['div' => 'Rangpur', 'name' => 'Lalmonirhat', 'lat' => 25.9923, 'lon' => 89.2847],
    ['div' => 'Rangpur', 'name' => 'Nilphamari', 'lat' => 25.9318, 'lon' => 88.856],
    ['div' => 'Rangpur', 'name' => 'Panchagarh', 'lat' => 26.3411, 'lon' => 88.5542],
    ['div' => 'Rangpur', 'name' => 'Thakurgaon', 'lat' => 26.0337, 'lon' => 88.4617],
    // Mymensingh division
    ['div' => 'Mymensingh', 'name' => 'Mymensingh', 'lat' => 24.7471, 'lon' => 90.4203],
    ['div' => 'Mymensingh', 'name' => 'Jamalpur', 'lat' => 24.9375, 'lon' => 89.9378],
    ['div' => 'Mymensingh', 'name' => 'Netrokona', 'lat' => 24.8703, 'lon' => 90.7279],
    ['div' => 'Mymensingh', 'name' => 'Sherpur', 'lat' => 25.0204, 'lon' => 90.0152],
];

// Alternate / purono nam gulo
$ALIASES = [
    'chittagong' => 'chattogram', 'comilla' => 'cumilla', 'bogra' => 'bogura',
    'jessore' => 'jashore', 'barisal' => 'barishal', 'coxs bazar' => "cox's bazar",
    "cox’s bazar" => "cox's bazar", 'coxsbazar' => "cox's bazar", 'maulvibazar' => 'moulvibazar',
    'nawabganj' => 'chapainawabganj', 'khagrachari' => 'khagrachhari', 'jhalakathi' => 'jhalokati',
    'netrakona' => 'netrokona', 'munshigonj' => 'munshiganj', 'narayangonj' => 'narayanganj',
];

/* ---------- Helper functions ---------- */

function h($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function http_get(string $url): ?string {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT      => 'WeatherApp/1.0',
        ]);
        $out  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($out !== false && $code === 200) ? $out : null;
    }
    $ctx = stream_context_create(['http' => [
        'timeout' => 10,
        'header'  => "User-Agent: WeatherApp/1.0\r\n",
    ]]);
    $out = @file_get_contents($url, false, $ctx);
    return $out === false ? null : $out;
}

function fetch_json(string $url, int $ttl = CACHE_TTL): ?array {
    $dir = sys_get_temp_dir() . '/weather_cache';
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    $file = $dir . '/' . md5($url) . '.json';

    if (is_file($file) && (time() - filemtime($file)) < $ttl) {
        $cached = json_decode((string)file_get_contents($file), true);
        if (is_array($cached)) {
            return $cached;
        }
    }

    $raw = http_get($url);
    if ($raw === null) {
        return null;
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return null;
    }
    @file_put_contents($file, $raw);
    return $data;
}

/** Query string banai, current params rekhe kichu override kore */
function qs(array $override = []): string {
    $base = array_intersect_key($_GET, array_flip(['city', 'lat', 'lon', 'name', 'unit']));
    $q = array_merge($base, $override);
    foreach ($q as $k => $v) {
        if ($v === null || $v === '') {
            unset($q[$k]);
        }
    }
    return '?' . http_build_query($q);
}

/** WMO weather code -> [line1, line2, theme] */
function wx_info(int $c, bool $day): array {
    switch (true) {
        case $c === 0:
            return $day ? ['Clear', 'and Sunny', 'clear'] : ['Clear', 'Night Sky', 'night'];
        case $c === 1:
            return $day ? ['Mostly Clear', 'with Few Clouds', 'clear'] : ['Mostly Clear', 'Night Sky', 'night'];
        case $c === 2:
            return $day ? ['Partly Cloudy', 'with Sunny Breaks', 'cloudy'] : ['Partly Cloudy', 'and Calm Night', 'night'];
        case $c === 3:
            return ['Overcast', 'and Gloomy', 'cloudy'];
        case $c === 45 || $c === 48:
            return ['Foggy', 'and Misty', 'fog'];
        case $c >= 51 && $c <= 55:
            return ['Light Drizzle', 'with Passing Showers', 'rain'];
        case $c === 56 || $c === 57:
            return ['Freezing Drizzle', 'and Cold', 'rain'];
        case $c === 61:
            return ['Light Rain', 'with Showers', 'rain'];
        case $c === 63:
            return ['Rainy', 'with Steady Showers', 'rain'];
        case $c === 65:
            return ['Stormy', 'with Heavy Rain', 'rain'];
        case $c === 66 || $c === 67:
            return ['Freezing Rain', 'and Icy Roads', 'rain'];
        case $c === 71 || $c === 73 || $c === 75 || $c === 77:
            return ['Snowy', 'with Light Flurries', 'snow'];
        case $c === 80 || $c === 81:
            return ['Rain Showers', 'on and off', 'rain'];
        case $c === 82:
            return ['Violent Showers', 'with Heavy Rain', 'rain'];
        case $c === 85 || $c === 86:
            return ['Snow Showers', 'and Cold', 'snow'];
        case $c === 95:
            return ['Thunderstorm', 'with Lightning', 'storm'];
        case $c === 96 || $c === 99:
            return ['Thunderstorm', 'with Hail', 'storm'];
        default:
            return ['Unknown', 'Conditions', 'cloudy'];
    }
}

function wx_icon(int $c, bool $day = true): string {
    if ($c === 0 || $c === 1) return $day ? '☀️' : '🌙';
    if ($c === 2) return $day ? '⛅' : '☁️';
    if ($c === 3) return '☁️';
    if ($c === 45 || $c === 48) return '🌫️';
    if ($c >= 51 && $c <= 57) return '🌦️';
    if (($c >= 61 && $c <= 67) || ($c >= 80 && $c <= 82)) return '🌧️';
    if (($c >= 71 && $c <= 77) || $c === 85 || $c === 86) return '❄️';
    if ($c >= 95) return '⛈️';
    return '🌡️';
}

function compass(float $deg): string {
    $dirs = ['N', 'NE', 'E', 'SE', 'S', 'SW', 'W', 'NW'];
    return $dirs[((int)round($deg / 45)) % 8];
}

/** Next 24 ghonta er temperature diye smooth wave SVG (line nijei draw hoy) */
function wave_svg(array $temps, array $times): string {
    $n = count($temps);
    if ($n < 2) {
        return '';
    }
    $W = 1200; $H = 190; $padX = 50; $top = 55; $bot = 48;
    $min = min($temps);
    $max = max($temps);
    $range = max($max - $min, 1);

    $pts = [];
    foreach ($temps as $i => $t) {
        $x = $padX + ($W - 2 * $padX) * $i / ($n - 1);
        $y = $top + ($H - $top - $bot) * (1 - ($t - $min) / $range);
        $pts[] = [$x, $y];
    }

    $d = sprintf('M%.1F,%.1F', $pts[0][0], $pts[0][1]);
    for ($i = 1; $i < $n; $i++) {
        $mx = ($pts[$i - 1][0] + $pts[$i][0]) / 2;
        $d .= sprintf(' C%.1F,%.1F %.1F,%.1F %.1F,%.1F',
            $mx, $pts[$i - 1][1], $mx, $pts[$i][1], $pts[$i][0], $pts[$i][1]);
    }
    $area = $d . sprintf(' L%.1F,%d L%.1F,%d Z', $pts[$n - 1][0], $H, $pts[0][0], $H);

    $svg  = '<svg class="wave-svg" viewBox="0 0 ' . $W . ' ' . $H . '" role="img" aria-label="Next 24 hours temperature">';
    $svg .= '<defs><linearGradient id="wg" x1="0" y1="0" x2="0" y2="1">'
          . '<stop offset="0" stop-color="#fff" stop-opacity=".28"/>'
          . '<stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient></defs>';
    $svg .= '<path class="wv-area" d="' . $area . '" fill="url(#wg)"/>';
    $svg .= '<path class="wv-line" pathLength="1" d="' . $d . '" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>';

    $k = 0;
    for ($i = 0; $i < $n; $i += 3) {
        $x = $pts[$i][0];
        $y = $pts[$i][1];
        $time = $i === 0 ? 'NOW' : substr($times[$i], 11, 5);
        $svg .= '<g class="wv-pt" style="--i:' . $k . '">';
        $svg .= sprintf('<circle cx="%.1F" cy="%.1F" r="4.5" fill="#fff"/>', $x, $y);
        $svg .= sprintf('<text x="%.1F" y="%.1F" text-anchor="middle" class="wv-t">%d°</text>', $x, $y - 14, round($temps[$i]));
        $svg .= sprintf('<text x="%.1F" y="%d" text-anchor="middle" class="wv-h">%s</text>', $x, $H - 14, h($time));
        $svg .= '</g>';
        $k++;
    }
    $svg .= '</svg>';
    return $svg;
}

/** 64 zelar live data (ek request e) -> report + city list + suggestions */
function fetch_districts(array $list, string $unit): array {
    $lats = []; $lons = [];
    foreach ($list as $c) {
        $lats[] = $c['lat'];
        $lons[] = $c['lon'];
    }
    $d = fetch_json('https://api.open-meteo.com/v1/forecast?' . http_build_query([
        'latitude'         => implode(',', $lats),
        'longitude'        => implode(',', $lons),
        'current'          => 'temperature_2m,relative_humidity_2m,apparent_temperature,is_day,precipitation,weather_code,wind_speed_10m,wind_direction_10m',
        'daily'            => 'temperature_2m_max,temperature_2m_min,precipitation_probability_max',
        'forecast_days'    => 1,
        'timezone'         => 'auto',
        'temperature_unit' => $unit === 'f' ? 'fahrenheit' : 'celsius',
        'wind_speed_unit'  => $unit === 'f' ? 'mph' : 'kmh',
    ]), 300);
    if ($d === null) {
        return [];
    }
    if (isset($d['current'])) {
        $d = [$d]; // single object hole list e convert
    }
    // 64 zelar AQI (ek request e)
    $aq = fetch_json('https://air-quality-api.open-meteo.com/v1/air-quality?' . http_build_query([
        'latitude'  => implode(',', $lats),
        'longitude' => implode(',', $lons),
        'current'   => 'us_aqi',
        'timezone'  => 'auto',
    ]), 900) ?? [];
    if (isset($aq['current'])) {
        $aq = [$aq];
    }
    $rows = [];
    foreach ($list as $i => $c) {
        if (!isset($d[$i]['current'])) {
            continue;
        }
        $cur  = $d[$i]['current'];
        $dl   = $d[$i]['daily'] ?? [];
        $code = (int)$cur['weather_code'];
        $day  = (bool)$cur['is_day'];
        $info = wx_info($code, $day);
        $t    = (int)round($cur['temperature_2m']);
        $rows[] = [
            'name'  => $c['name'],
            'div'   => $c['div'],
            'lat'    => $c['lat'],
            'lon'    => $c['lon'],
            'people' => $c['people'] ?? 0,
            'code'  => $code,
            'icon'  => wx_icon($code, $day),
            'cond'  => $info[0],
            'temp'  => $t,
            'feels' => (int)round($cur['apparent_temperature']),
            'hi'    => (int)round($dl['temperature_2m_max'][0] ?? $t),
            'lo'    => (int)round($dl['temperature_2m_min'][0] ?? $t),
            'hum'   => (int)$cur['relative_humidity_2m'],
            'wind'  => (int)round($cur['wind_speed_10m']),
            'dir'   => compass((float)$cur['wind_direction_10m']),
            'rain'  => round((float)$cur['precipitation'], 1),
            'pop'   => (int)($dl['precipitation_probability_max'][0] ?? 0),
            'aqi'   => isset($aq[$i]['current']['us_aqi']) ? (int)round($aq[$i]['current']['us_aqi']) : null,
            'obs'   => substr((string)($cur['time'] ?? ''), 11, 5),
        ];
    }
    return $rows;
}

/** Jekono desh er shobcheye boro 60 ta shohor (GeoNames open data) */
function fetch_cities(string $cc): array {
    $d = fetch_json('https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/geonames-all-cities-with-a-population-1000/records?' . http_build_query([
        'where'    => 'country_code="' . $cc . '"',
        'order_by' => 'population desc',
        'limit'    => 60,
        'select'   => 'ascii_name,population,coordinates',
    ]), 86400);
    $list = [];
    foreach ($d['results'] ?? [] as $r) {
        if (!isset($r['coordinates']['lat'], $r['coordinates']['lon'])) {
            continue;
        }
        $list[] = ['name' => $r['ascii_name'], 'div' => '', 'people' => (int)$r['population'],
                   'lat' => $r['coordinates']['lat'], 'lon' => $r['coordinates']['lon']];
    }
    return $list;
}

function bst_time(): string {
    return (new DateTime('now', new DateTimeZone('Asia/Dhaka')))->format('H:i');
}

/* ---------- Input ---------- */

$unit  = (isset($_GET['unit']) && $_GET['unit'] === 'f') ? 'f' : 'c';

// Live report refresh endpoint: ?report=1  -> JSON
if (isset($_GET['report'])) {
    $cc = strtoupper((string)($_GET['cc'] ?? 'BD'));
    $list = $QUICK_CITIES;
    if ($cc !== 'BD' && preg_match('/^[A-Z]{2}$/', $cc)) {
        $list = fetch_cities($cc);
    }
    $rows = $list ? fetch_districts($list, $unit) : [];
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode([
        'ok'      => count($rows) > 0,
        'unit'    => $unit,
        'wu'      => $unit === 'f' ? 'mph' : 'km/h',
        'updated' => bst_time(),
        'rows'    => $rows,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
$uSym  = $unit === 'f' ? '°F' : '°C';
$wUnit = $unit === 'f' ? 'mph' : 'km/h';
$error = '';

$place = [
    'name'    => DEFAULT_NAME,
    'country' => DEFAULT_COUNTRY,
    'lat'     => DEFAULT_LAT,
    'lon'     => DEFAULT_LON,
];

if (isset($_GET['lat'], $_GET['lon']) && is_numeric($_GET['lat']) && is_numeric($_GET['lon'])) {
    // Browser geolocation theke
    $place['lat']     = max(-90, min(90, (float)$_GET['lat']));
    $place['lon']     = max(-180, min(180, (float)$_GET['lon']));
    $name             = trim((string)($_GET['name'] ?? 'Your location'));
    $place['name']    = mb_substr($name !== '' ? $name : 'Your location', 0, 60);
    $place['country'] = '';
} elseif (!empty($_GET['city'])) {
    $q   = trim((string)$_GET['city']);
    $qk  = mb_strtolower($q);
    if (isset($ALIASES[$qk])) {
        $qk = $ALIASES[$qk];
    }
    $hit = null;
    foreach ($QUICK_CITIES as $c) {
        if (mb_strtolower($c['name']) === $qk) { $hit = $c; break; }
    }
    $geo = null;
    if ($hit !== null) {
        $geo = ['results' => [['name' => $hit['name'], 'country' => 'Bangladesh', 'latitude' => $hit['lat'], 'longitude' => $hit['lon']]]];
    } else {
        $geo = fetch_json('https://geocoding-api.open-meteo.com/v1/search?' . http_build_query([
        'name' => $q, 'count' => 1, 'language' => 'en', 'format' => 'json',
    ]));
    }
    if (!empty($geo['results'][0])) {
        $r = $geo['results'][0];
        $place = [
            'name'    => $r['name'],
            'country' => $r['country'] ?? '',
            'lat'     => (float)$r['latitude'],
            'lon'     => (float)$r['longitude'],
        ];
    } else {
        $error = '"' . $q . '" No city was found with that name. Showing the weather for Dhaka.';
    }
}

/* ---------- Weather data ---------- */

$unitParams = [
    'temperature_unit' => $unit === 'f' ? 'fahrenheit' : 'celsius',
    'wind_speed_unit'  => $unit === 'f' ? 'mph' : 'kmh',
];

$wx = fetch_json('https://api.open-meteo.com/v1/forecast?' . http_build_query(array_merge([
    'latitude'      => $place['lat'],
    'longitude'     => $place['lon'],
    'current'       => 'temperature_2m,relative_humidity_2m,apparent_temperature,is_day,precipitation,weather_code,wind_speed_10m,wind_direction_10m',
    'hourly'        => 'temperature_2m',
    'daily'         => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,uv_index_max',
    'timezone'      => 'auto',
    'forecast_days' => 7,
], $unitParams)));

if ($wx === null || !isset($wx['current'], $wx['daily'], $wx['hourly'])) {
    $wx = null;
    if ($error === '') {
        $error = 'Failed to load weather data. Verify your internet connection and ensure cURL or allow_url_fopen is enabled on the server..';
    }
}

// 64 zelar live data (list + report + search suggestion er jonno)
$cityRows = ($wx !== null) ? fetch_districts($QUICK_CITIES, $unit) : [];

// Air quality (Open-Meteo Air Quality API, key lage na)
$aqi = null;
if ($wx !== null) {
    $aq = fetch_json('https://air-quality-api.open-meteo.com/v1/air-quality?' . http_build_query([
        'latitude'  => $place['lat'],
        'longitude' => $place['lon'],
        'current'   => 'us_aqi,pm2_5,pm10,ozone,nitrogen_dioxide',
        'timezone'  => 'auto',
    ]), 900);
    if (isset($aq['current']['us_aqi'])) {
        $air = $aq['current'];
        $aqi = (int)round($air['us_aqi']);
        if ($aqi <= 50)      { $aqInfo = ['Good', '#5ee08a', 'Air is clean. Enjoy being outside.']; }
        elseif ($aqi <= 100) { $aqInfo = ['Moderate', '#f4e25a', 'Fine for most. Sensitive people should take it easy.']; }
        elseif ($aqi <= 150) { $aqInfo = ['Unhealthy for sensitive groups', '#ffb04a', 'Children, elderly and asthma patients should limit time outside.']; }
        elseif ($aqi <= 200) { $aqInfo = ['Unhealthy', '#ff6b6b', 'Wear a mask outside and avoid heavy exercise.']; }
        elseif ($aqi <= 300) { $aqInfo = ['Very unhealthy', '#c77dff', 'Stay indoors if you can.']; }
        else                 { $aqInfo = ['Hazardous', '#d9486e', 'Avoid going outside.']; }
    }
}

$allNames = [];
foreach ($QUICK_CITIES as $c) {
    $allNames[] = [$c['name'], $c['div']];
}
$distJson = json_encode([
    'unit'    => $unit,
    'wu'      => $wUnit,
    'updated' => bst_time(),
    'all'     => $allNames,
    'rows'    => $cityRows,
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

/* ---------- View data ---------- */

$theme = 'rain';
$tz    = 'Asia/Dhaka';
$lightning = false;
$rainLevel = 2;
if ($wx !== null) {
    $cur    = $wx['current'];
    $daily  = $wx['daily'];
    $tz     = $wx['timezone'] ?? 'UTC';
    $isDay  = (bool)$cur['is_day'];
    $code   = (int)$cur['weather_code'];
    list($line1, $line2, $theme) = wx_info($code, $isDay);

    $temp    = (int)round($cur['temperature_2m']);
    $feels   = (int)round($cur['apparent_temperature']);
    $hum     = (int)$cur['relative_humidity_2m'];
    $wind    = (int)round($cur['wind_speed_10m']);
    $windDir = compass((float)$cur['wind_direction_10m']);
    $hi      = (int)round($daily['temperature_2m_max'][0]);
    $lo      = (int)round($daily['temperature_2m_min'][0]);
    $rainP   = (int)($daily['precipitation_probability_max'][0] ?? 0);
    $uv      = round((float)($daily['uv_index_max'][0] ?? 0), 1);
    $uvPct   = (int)round(min($uv / 11, 1) * 100);
    if ($uv < 3)       { $uvLabel = 'Low'; }
    elseif ($uv < 6)   { $uvLabel = 'Moderate'; }
    elseif ($uv < 8)   { $uvLabel = 'High'; }
    elseif ($uv < 11)  { $uvLabel = 'Very high'; }
    else               { $uvLabel = 'Extreme'; }
    // Bijli: thunderstorm + heavy rain
    $lightning = ($code >= 95) || $code === 65 || $code === 82;
    // Brishtir tibrota: 0 = nei, 1 = halka, 2 = moderate, 3 = bhishon
    $rainLevel = 0;
    if (($code >= 51 && $code <= 57) || $code === 61 || $code === 66 || $code === 80) { $rainLevel = 1; }
    elseif ($code === 63 || $code === 67 || $code === 81) { $rainLevel = 2; }
    elseif ($code === 65 || $code === 82 || $code >= 95) { $rainLevel = 3; }

    $desc = sprintf(
        'Feels like %d°. Winds %s at %d %s. Humidity %d%%. High %d°, low %d° today, with a %d%% chance of rain.',
        $feels, $windDir, $wind, $wUnit, $hum, $hi, $lo, $rainP
    );

    // Next 3 days
    $weekMin = min($daily['temperature_2m_min']);
    $weekMax = max($daily['temperature_2m_max']);
    $weekRange = max($weekMax - $weekMin, 1);
    $nextDays = [];
    for ($i = 1; $i <= 3; $i++) {
        if (!isset($daily['time'][$i])) break;
        $dHi = $daily['temperature_2m_max'][$i];
        $dLo = $daily['temperature_2m_min'][$i];
        $nextDays[] = [
            'label' => date('D', strtotime($daily['time'][$i])),
            'icon'  => wx_icon((int)$daily['weather_code'][$i]),
            'hi'    => (int)round($dHi),
            'lo'    => (int)round($dLo),
            'bar'   => (int)max(12, round(($dHi - $weekMin) / $weekRange * 100)),
        ];
    }

    // Next 24 hours wave
    $prefix = substr($cur['time'], 0, 13);
    $start  = 0;
    foreach ($wx['hourly']['time'] as $i => $t) {
        if (substr($t, 0, 13) === $prefix) { $start = $i; break; }
    }
    $waveTemps = array_slice($wx['hourly']['temperature_2m'], $start, 24);
    $waveTimes = array_slice($wx['hourly']['time'], $start, 24);

    $dateObj = new DateTime($cur['time']);
    $dateTxt = $dateObj->format('d M');
    $yearTxt = $dateObj->format('Y');
    $timeTxt = $dateObj->format('H:i');
}

$placeLabel = $place['name'] . ($place['country'] !== '' ? ', ' . $place['country'] : '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Weather Forecast<?= $wx !== null ? ' · ' . h($place['name']) : '' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    <style>
/* ===== Animatable theme colors (smooth background change between cities) ===== */
@property --a    { syntax: '<color>';  inherits: true; initial-value: #7a99d6; }
@property --b    { syntax: '<color>';  inherits: true; initial-value: #4261a8; }
@property --tone { syntax: '<number>'; inherits: true; initial-value: 1; }

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --text: #fff;
    --muted: rgba(255, 255, 255, .74);
    --glass: rgba(255, 255, 255, .13);
    --glass-line: rgba(255, 255, 255, .26);
    --ease: cubic-bezier(.22, 1, .36, 1);
    --radius: 20px;
}

body[data-theme="rain"]   { --a: #8aa6dc; --b: #4a68b4; --tone: .94; }
body[data-theme="clear"]  { --a: #5db4ff; --b: #2f7fe0; --tone: 1; }
body[data-theme="night"]  { --a: #2e3d79; --b: #0d1636; --tone: .72; }
body[data-theme="cloudy"] { --a: #92a7c6; --b: #5d7396; --tone: .96; }
body[data-theme="fog"]    { --a: #b0bbc7; --b: #7e8c9c; --tone: 1; }
body[data-theme="storm"]  { --a: #56619a; --b: #1c2247; --tone: .66; }
body[data-theme="snow"]   { --a: #b0c9e8; --b: #7094c0; --tone: 1; }

html { min-height: 100%; }

body {
    min-height: 100vh;
    font-family: "Inter Tight", "Inter", "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial, sans-serif;
    color: var(--text);
    background: linear-gradient(160deg, var(--a), var(--b)) fixed;
    transition: --a 1.5s ease, --b 1.5s ease, --tone 1.5s ease;
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
}

/* Soft out-of-focus glass lights */
.bg {
    position: fixed;
    inset: -10%;
    z-index: 0;
    pointer-events: none;
    background:
        radial-gradient(40vw 28vw at 18% 12%, rgba(255, 255, 255, .30), transparent 70%),
        radial-gradient(34vw 26vw at 86% 88%, rgba(30, 50, 160, .38), transparent 70%),
        radial-gradient(22vw 16vw at 62% 22%, rgba(255, 255, 255, .14), transparent 70%);
    animation: drift 26s ease-in-out infinite alternate;
}
@keyframes drift {
    from { transform: translate3d(-2%, -1%, 0) scale(1); }
    to   { transform: translate3d(2%, 2%, 0) scale(1.06); }
}

#fx {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
    opacity: 0;
    transition: opacity 1s ease;
}
#fx.on { opacity: 1; }

/* Lightning flash */
body::after {
    content: "";
    position: fixed;
    inset: 0;
    background: radial-gradient(70vw 50vh at 50% 40%, #fff, rgba(255, 255, 255, .5));
    opacity: 0;
    pointer-events: none;
    z-index: 6;
    transition: opacity .35s ease-out;
}
body.flash::after { opacity: .34; transition-duration: .05s; }

/* Top loading bar (page change) */
#loadbar {
    position: fixed;
    top: 0; left: 0;
    height: 2px;
    width: 0;
    background: #fff;
    box-shadow: 0 0 10px rgba(255, 255, 255, .9);
    z-index: 20;
    opacity: 0;
}
body.loading #loadbar { opacity: 1; width: 82%; transition: width 1.6s var(--ease); }
body.loaded  #loadbar { opacity: 0; width: 100%; transition: width .25s ease, opacity .5s ease .25s; }

/* ===== Reveal animations (blur -> sharp, staggered) ===== */
.reveal {
    opacity: 0;
    filter: blur(14px);
    transform: translateY(22px);
    animation: reveal 1.05s var(--ease) var(--d, 0s) forwards;
}
@keyframes reveal {
    to { opacity: 1; filter: none; transform: none; }
}

.app.out .reveal,
.app.out .hero-in {
    animation: leave .38s ease-in forwards;
}
@keyframes leave {
    from { opacity: 1; filter: none; transform: none; }
    to   { opacity: 0; filter: blur(12px); transform: translateY(-12px); }
}

.app {
    position: relative;
    z-index: 2;
    max-width: 1440px;
    margin: 0 auto;
    padding: 22px 32px 16px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* ===== Top bar ===== */
.topbar {
    position: relative;
    z-index: 30;
    display: flex;
    align-items: center;
    gap: 28px;
    flex-wrap: wrap;
}
.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text);
    text-decoration: none;
    font-weight: 600;
    font-size: .92rem;
    margin-right: auto;
}
.logo-mark {
    display: grid;
    place-items: center;
    width: 34px; height: 34px;
    border-radius: 11px;
    background: var(--glass);
    border: 1px solid var(--glass-line);
    font-size: 1.1rem;
    transition: transform .6s var(--ease);
}
.logo:hover .logo-mark { transform: rotate(180deg); }

.clock, .date { display: flex; align-items: baseline; gap: 8px; }
.clock span, .date span { font-size: 1.3rem; font-weight: 300; letter-spacing: .02em; font-variant-numeric: tabular-nums; }
.clock small, .date small { font-size: .62rem; color: var(--muted); text-transform: uppercase; letter-spacing: .1em; }

.search {
    position: relative;
    display: flex;
    gap: 6px;
    padding: 5px;
    background: var(--glass);
    border: 1px solid var(--glass-line);
    border-radius: 999px;
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    transition: box-shadow .4s var(--ease), background .4s var(--ease);
}
.search:focus-within { background: rgba(255, 255, 255, .22); box-shadow: 0 0 0 3px rgba(255, 255, 255, .18); }
.search input {
    width: 160px;
    padding: 8px 14px;
    background: transparent;
    border: 0;
    outline: 0;
    color: var(--text);
    font: inherit;
    font-size: .9rem;
    transition: width .5s var(--ease);
}
.search input:focus { width: 210px; }
.search input::placeholder { color: var(--muted); }
.search button {
    padding: 8px 16px;
    border: 0;
    border-radius: 999px;
    background: #fff;
    color: #24366b;
    font: inherit;
    font-weight: 600;
    font-size: .85rem;
    cursor: pointer;
    transition: transform .3s var(--ease), box-shadow .3s var(--ease);
}
.search button:hover  { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(10, 20, 70, .25); }
.search button:active { transform: scale(.96); }
.search button.ghost {
    background: transparent;
    color: var(--text);
    border: 1px solid var(--glass-line);
    padding: 8px 12px;
    font-size: 1rem;
    line-height: 1;
}
.search button:disabled { opacity: .6; cursor: wait; }

.units {
    position: relative;
    display: flex;
    background: var(--glass);
    border: 1px solid var(--glass-line);
    border-radius: 999px;
    padding: 3px;
}
.units a {
    position: relative;
    z-index: 1;
    padding: 6px 14px;
    color: var(--text);
    text-decoration: none;
    font-size: .84rem;
    border-radius: 999px;
    transition: background .4s var(--ease), color .4s var(--ease);
}
.units a.on { background: #fff; color: #24366b; font-weight: 600; }

.notice {
    margin-top: 18px;
    padding: 12px 16px;
    border-radius: 14px;
    background: rgba(255, 255, 255, .18);
    border: 1px solid var(--glass-line);
    font-size: .9rem;
}

/* ===== Stage ===== */
.stage {
    flex: 1;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr) minmax(0, 1fr);
    align-items: center;
    gap: 16px;
    padding: 24px 0 6px;
}
.left, .right, .hero { will-change: transform; }

/* Left */
.left h1 {
    font-weight: 400;
    font-size: clamp(2.8rem, 5.6vw, 5.4rem);
    line-height: 1.02;
    letter-spacing: -.03em;
}
.left h1 .line { display: block; }
.left h1 .sub {
    font-weight: 300;
    font-size: .56em;
    margin-top: 8px;
    letter-spacing: -.015em;
}
.desc {
    max-width: 400px;
    margin-top: 20px;
    font-size: .86rem;
    line-height: 1.65;
    color: var(--muted);
}

.days { display: flex; gap: 30px; margin-top: 30px; flex-wrap: wrap; }
.day { min-width: 92px; }
.day-temp { font-size: 2.1rem; font-weight: 300; font-variant-numeric: tabular-nums; }
.day-name { font-size: .7rem; color: var(--muted); margin-top: 2px; white-space: nowrap; }
.bar { height: 3px; margin-top: 10px; border-radius: 3px; background: rgba(255, 255, 255, .22); overflow: hidden; }
.bar i {
    display: block;
    height: 100%;
    width: 0;
    border-radius: 3px;
    background: linear-gradient(90deg, #7fe0ff, #ffe27a);
    animation: grow 1.4s var(--ease) calc(var(--d, 0s) + .5s) forwards;
}
@keyframes grow { to { width: var(--w, 50%); } }

/* Widgets: donut + UV slider */
.widgets { display: flex; align-items: center; gap: 20px; margin-top: 30px; }
.donut { position: relative; width: 74px; height: 74px; flex: none; }
.donut svg { width: 100%; height: 100%; transform: rotate(-90deg); }
.donut circle { fill: none; stroke-width: 7; }
.donut .trk { stroke: rgba(255, 255, 255, .2); }
.donut .val {
    stroke: url(#dg);
    stroke-linecap: round;
    stroke-dasharray: 0 100;
    animation: dash 1.8s var(--ease) calc(var(--d, 0s) + .5s) forwards;
}
@keyframes dash { to { stroke-dasharray: var(--v, 50) 100; } }
.donut b {
    position: absolute; inset: 0;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 2px; line-height: 1;
    font-size: .98rem; font-weight: 500;
}
.donut small {
    font-size: .42rem; font-weight: 400; color: var(--muted);
    letter-spacing: .1em; text-transform: uppercase;
}
.uv { width: 190px; }
.uv-top { display: flex; justify-content: space-between; font-size: .72rem; color: var(--muted); margin-bottom: 9px; }
.uv-top b { color: #fff; font-weight: 500; }
.uv-bar {
    position: relative;
    height: 6px;
    border-radius: 6px;
    background: linear-gradient(90deg, #5ee08a, #e8e35a, #ffb04a, #ff5d5d, #b05bff);
}
.uv-bar i {
    position: absolute;
    top: 50%;
    left: 0;
    width: 16px; height: 16px;
    margin: -8px 0 0 -8px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 2px 10px rgba(10, 20, 70, .35);
    animation: knob 1.8s var(--ease) calc(var(--d, 0s) + .6s) forwards;
}
@keyframes knob { to { left: var(--p, 40%); } }

.aqi { width: min(100%, 360px); text-align: left; margin-top: 22px; padding: 14px 16px; border-radius: var(--radius); background: var(--glass); border: 1px solid var(--glass-line); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }
.aqi-top { display: flex; align-items: center; gap: 14px; }
.aqi-top > b { font-size: 2.6rem; font-weight: 300; line-height: 1; color: var(--c); }
.aqi small { display: block; font-size: .62rem; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); }
.aqi strong { font-weight: 600; font-size: .95rem; }
.aqi-bar { position: relative; height: 6px; margin-top: 12px; border-radius: 6px; background: linear-gradient(90deg, #5ee08a 0 16%, #f4e25a 25%, #ffb04a 42%, #ff6b6b 58%, #c77dff 83%, #d9486e); }
.aqi-bar i { position: absolute; top: -4px; width: 14px; height: 14px; margin-left: -7px; border-radius: 50%; background: #fff; box-shadow: 0 2px 8px rgba(10, 20, 70, .4); }
.aqi p { margin-top: 10px; font-size: .76rem; color: var(--muted); }
.aqi ul { list-style: none; display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-top: 10px; }
.aqi li b { display: block; font-weight: 500; }
.aqi li span { display: block; font-size: .58rem; color: var(--muted); }

/* ===== Hero (cloud / sun / moon) ===== */
.hero { display: grid; place-items: center; min-height: 280px; }
.hero-in {
    position: relative;
    display: grid;
    place-items: center;
    animation: heroIn 1.6s var(--ease) .35s both;
}
@keyframes heroIn {
    from { opacity: 0; filter: blur(22px); transform: scale(.82) translateY(30px); }
    to   { opacity: 1; filter: blur(0);    transform: none; }
}
.float { animation: float 9s ease-in-out infinite; }
@keyframes float {
    0%, 100% { transform: translate3d(0, 0, 0); }
    50%      { transform: translate3d(0, -14px, 0); }
}

.cloudbox {
    position: relative;
    width: min(42vw, 640px);
    aspect-ratio: 16 / 9;
    filter: brightness(var(--tone)) drop-shadow(0 30px 36px rgba(15, 30, 90, .26));
    transition: filter .12s ease-out;
}
.cloud-gl, .cloud-svg { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; }
.cloud-svg { z-index: 1; }
.cloudbox.gl .cloud-fallback { display: none; }
.hero-in.zap .cloudbox { filter: brightness(calc(var(--tone) + .28)) drop-shadow(0 0 46px rgba(205, 222, 255, .85)); }

.bolts { opacity: 0; }
.bolts.on { animation: boltFlicker .62s linear forwards; }
@keyframes boltFlicker {
    0%   { opacity: 0; }
    6%   { opacity: 1; }
    14%  { opacity: .25; }
    22%  { opacity: 1; }
    48%  { opacity: .9; }
    60%  { opacity: .2; }
    72%  { opacity: .8; }
    100% { opacity: 0; }
}
.bolt-glow { stroke: rgba(170, 200, 255, .85); stroke-width: 9; fill: none; stroke-linecap: round; stroke-linejoin: round; filter: blur(5px); }
.bolt-core { stroke: #fff; stroke-width: 2.4; fill: none; stroke-linecap: round; stroke-linejoin: round; }

.sun {
    position: relative;
    width: min(24vw, 250px);
    aspect-ratio: 1;
}
.sun::before {
    content: "";
    position: absolute;
    inset: -75%;
    background: repeating-conic-gradient(from 0deg, rgba(255, 240, 175, .34) 0 3deg, transparent 3deg 12deg);
    filter: blur(1.5px);
    -webkit-mask: radial-gradient(circle, #000 16%, transparent 60%);
            mask: radial-gradient(circle, #000 16%, transparent 60%);
    animation: spin 70s linear infinite;
}
.sun::after {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: radial-gradient(circle at 38% 34%, #fffdf0, #ffe27a 55%, #ffb52e);
    box-shadow: 0 0 60px 20px rgba(255, 220, 110, .55), 0 0 160px 60px rgba(255, 220, 110, .28);
    animation: pulse 5s ease-in-out infinite;
}
.sun.mini { position: absolute; z-index: 0; width: 34%; right: 4%; top: -8%; }
@keyframes spin  { to { transform: rotate(360deg); } }
@keyframes pulse { 50% { transform: scale(1.05); box-shadow: 0 0 80px 28px rgba(255, 220, 110, .6), 0 0 190px 70px rgba(255, 220, 110, .3); } }

.moon {
    position: relative;
    width: min(21vw, 220px);
    aspect-ratio: 1;
    border-radius: 50%;
    background:
        radial-gradient(circle at 36% 38%, rgba(160, 172, 210, .55) 0 7%, transparent 8%),
        radial-gradient(circle at 62% 60%, rgba(160, 172, 210, .45) 0 10%, transparent 11%),
        radial-gradient(circle at 66% 30%, rgba(160, 172, 210, .4) 0 5%, transparent 6%),
        radial-gradient(circle at 36% 32%, #fff, #e0e7f8 58%, #b6c2e2);
    box-shadow: 0 0 50px 14px rgba(200, 215, 255, .35);
}
.moon.mini { position: absolute; z-index: 0; width: 28%; right: 6%; top: -6%; }

.stars i {
    position: fixed;
    width: 2px; height: 2px;
    border-radius: 50%;
    background: #fff;
    opacity: .2;
    animation: twinkle 3.2s ease-in-out var(--t, 0s) infinite;
    z-index: 1;
}
@keyframes twinkle { 50% { opacity: .95; transform: scale(1.7); } }

/* ===== Right ===== */
.right { text-align: right; display: flex; flex-direction: column; align-items: flex-end; }
.temp {
    font-size: clamp(5.6rem, 11.5vw, 10.5rem);
    font-weight: 200;
    line-height: .9;
    letter-spacing: -.045em;
    font-variant-numeric: tabular-nums;
}
.temp sup { font-size: .42em; vertical-align: top; font-weight: 300; margin-left: 4px; }
.place { margin-top: 12px; font-size: .76rem; letter-spacing: .15em; text-transform: uppercase; color: var(--muted); }
.chip {
    margin-top: 12px;
    padding: 6px 14px;
    border-radius: 999px;
    background: var(--glass);
    border: 1px solid var(--glass-line);
    font-size: .82rem;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.metrics {
    list-style: none;
    display: grid;
    grid-template-columns: repeat(4, auto);
    gap: 20px;
    margin-top: 22px;
}
.metrics li { display: flex; flex-direction: column; gap: 2px; align-items: flex-end; }
.metrics b { font-weight: 400; font-size: 1.15rem; font-variant-numeric: tabular-nums; }
.metrics small { font-size: .65em; color: var(--muted); font-weight: 400; }
.metrics span { font-size: .64rem; color: var(--muted); text-transform: uppercase; letter-spacing: .09em; }

.citybox {
    width: min(100%, 300px);
    margin-top: 24px;
    border-radius: var(--radius);
    background: var(--glass);
    border: 1px solid var(--glass-line);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    overflow: hidden;
}
.cityhead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 14px 8px;
    font-size: .64rem;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--muted);
    border-bottom: 1px solid rgba(255, 255, 255, .15);
}
.cityhead input {
    width: 110px;
    padding: 5px 10px;
    border-radius: 999px;
    border: 1px solid var(--glass-line);
    background: rgba(255, 255, 255, .12);
    color: var(--text);
    font: inherit;
    font-size: .74rem;
    letter-spacing: 0;
    text-transform: none;
    outline: 0;
    transition: background .3s var(--ease), width .5s var(--ease);
}
.cityhead input:focus { background: rgba(255, 255, 255, .22); width: 140px; }
.cityhead input::placeholder { color: var(--muted); }
.cities {
    list-style: none;
    max-height: 250px;
    overflow-y: auto;
    padding: 4px 8px;
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, .35) transparent;
    scroll-behavior: smooth;
}
.cities li[hidden] { display: none; }
.cities li + li { border-top: 1px solid rgba(255, 255, 255, .12); }
.cities a {
    display: grid;
    grid-template-columns: 1fr auto 3.2ch;
    align-items: center;
    gap: 12px;
    padding: 10px 10px;
    margin: 2px 0;
    border-radius: 12px;
    color: var(--text);
    text-decoration: none;
    font-size: .85rem;
    text-align: left;
    transition: background .35s var(--ease), transform .45s var(--ease);
}
.cities a:hover { background: rgba(255, 255, 255, .16); transform: translateX(-4px); }
.cities a.on { background: rgba(255, 255, 255, .24); font-weight: 600; }
.cities em { font-style: normal; }
.cities strong { font-weight: 400; text-align: right; font-variant-numeric: tabular-nums; }

/* ===== Wave ===== */
.wave { margin-top: 8px; }
.wave-title { font-size: .68rem; letter-spacing: .15em; text-transform: uppercase; color: var(--muted); margin-bottom: 2px; }
.wave-scroll { overflow-x: auto; padding-bottom: 4px; scrollbar-width: none; }
.wave-scroll::-webkit-scrollbar { display: none; }
.wave-svg { display: block; width: 100%; min-width: 860px; height: auto; overflow: visible; }
.wv-line {
    stroke-dasharray: 1;
    stroke-dashoffset: 1;
    animation: draw 2.6s cubic-bezier(.65, 0, .25, 1) 1.1s forwards;
}
@keyframes draw { to { stroke-dashoffset: 0; } }
.wv-area { opacity: 0; animation: fadeIn 1.6s ease 2.3s forwards; }
@keyframes fadeIn { to { opacity: 1; } }
.wv-pt {
    opacity: 0;
    transform-box: fill-box;
    animation: ptIn .8s var(--ease) calc(1.5s + var(--i, 0) * .22s) forwards;
}
@keyframes ptIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
.wv-t { fill: #fff; font-size: 15px; font-weight: 500; }
.wv-h { fill: rgba(255, 255, 255, .7); font-size: 12px; letter-spacing: .06em; }

.foot { margin-top: 8px; text-align: center; font-size: .66rem; color: var(--muted); }

/* ===== Responsive ===== */
@media (max-width: 1000px) {
    .stage { grid-template-columns: 1fr; gap: 12px; }
    .hero { order: 2; min-height: 220px; }
    .left { order: 1; }
    .right { order: 3; align-items: flex-start; text-align: left; }
    .metrics li { align-items: flex-start; }
    .cloudbox { width: min(88vw, 470px); }
    .sun { width: min(46vw, 220px); }
    .moon { width: min(40vw, 190px); }
    .topbar { gap: 14px; }
    .cities a:hover { transform: translateX(4px); }
}
@media (max-width: 560px) {
    .app { padding: 16px 16px 14px; }
    .search { width: 100%; }
    .search input, .search input:focus { flex: 1; width: auto; min-width: 0; }
    .metrics { grid-template-columns: repeat(2, auto); }
    .days { gap: 18px; }
    .widgets { flex-wrap: wrap; }
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { animation-duration: .01ms !important; animation-delay: 0s !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
    .wv-line { stroke-dashoffset: 0; }
}

/* ===== Search suggestions ===== */
.suggest {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    right: 0;
    min-width: 320px;
    max-height: 340px;
    overflow-y: auto;
    padding: 6px;
    border-radius: 18px;
    background: rgba(22, 38, 96, .58);
    border: 1px solid var(--glass-line);
    backdrop-filter: blur(22px) saturate(1.2);
    -webkit-backdrop-filter: blur(22px) saturate(1.2);
    box-shadow: 0 24px 50px rgba(8, 16, 56, .35);
    transform-origin: top center;
    animation: sugIn .32s var(--ease);
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, .35) transparent;
    z-index: 40;
}
.suggest[hidden] { display: none; }
@keyframes sugIn { from { opacity: 0; transform: translateY(-8px) scale(.97); filter: blur(6px); } to { opacity: 1; transform: none; filter: none; } }
.sg-item {
    display: grid;
    grid-template-columns: 1fr auto;
    align-items: center;
    gap: 12px;
    padding: 9px 12px;
    border-radius: 12px;
    cursor: pointer;
    transition: background .2s ease;
}
.sg-item.on, .sg-item:hover { background: rgba(255, 255, 255, .17); }
.sg-name { font-size: .9rem; }
.sg-name mark { background: none; color: #ffe27a; font-weight: 600; }
.sg-sub { display: block; margin-top: 1px; font-size: .68rem; color: var(--muted); }
.sg-r { font-size: .85rem; font-variant-numeric: tabular-nums; white-space: nowrap; }
.sg-tag { font-size: .58rem; letter-spacing: .1em; text-transform: uppercase; color: var(--muted); padding: 2px 7px; border: 1px solid var(--glass-line); border-radius: 999px; }
.sg-head { padding: 8px 12px 4px; font-size: .6rem; letter-spacing: .14em; text-transform: uppercase; color: var(--muted); }
.sg-empty { padding: 14px 12px; font-size: .82rem; color: var(--muted); }

/* ===== Report button + link ===== */
.rp-btn {
    padding: 9px 16px;
    border-radius: 999px;
    border: 1px solid var(--glass-line);
    background: var(--glass);
    color: var(--text);
    font: inherit;
    font-size: .84rem;
    cursor: pointer;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    transition: background .3s var(--ease), transform .3s var(--ease);
}
.rp-btn:hover { background: rgba(255, 255, 255, .24); transform: translateY(-1px); }
.linkbtn {
    background: none; border: 0; color: inherit; font: inherit;
    letter-spacing: inherit; text-transform: inherit; cursor: pointer;
    transition: color .25s ease;
}
.linkbtn:hover { color: #fff; text-decoration: underline; }

/* ===== Live report modal ===== */
body.rp-open { overflow: hidden; }
.report { position: fixed; inset: 0; z-index: 60; display: grid; place-items: center; padding: 3vh 3vw; }
.report[hidden] { display: none; }
.rp-back {
    position: absolute; inset: 0;
    background: rgba(8, 18, 62, .5);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    animation: backIn .4s ease both;
}
@keyframes backIn { from { opacity: 0; } to { opacity: 1; } }
.report.closing .rp-back { animation: fadeOut .3s ease forwards; }
@keyframes fadeOut { to { opacity: 0; } }
.rp-card {
    position: relative;
    display: flex;
    flex-direction: column;
    width: min(1180px, 100%);
    height: min(88vh, 860px);
    padding: 22px 24px 16px;
    border-radius: 26px;
    background: linear-gradient(160deg, rgba(60, 86, 168, .62), rgba(24, 40, 108, .72));
    border: 1px solid var(--glass-line);
    box-shadow: 0 40px 90px rgba(5, 12, 50, .5), inset 0 1px 0 rgba(255, 255, 255, .22);
    overflow: hidden;
    animation: cardIn .7s var(--ease) both;
}
.report.closing .rp-card { animation: cardOut .3s ease-in forwards; }
@keyframes cardIn  { from { opacity: 0; transform: translateY(40px) scale(.95); filter: blur(12px); } to { opacity: 1; transform: none; filter: none; } }
@keyframes cardOut { to { opacity: 0; transform: translateY(20px) scale(.97); filter: blur(8px); } }

.rp-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
.rp-title h2 { font-size: 1.35rem; font-weight: 500; letter-spacing: -.01em; }
.rp-title p { display: flex; align-items: center; gap: 8px; margin-top: 4px; font-size: .75rem; color: var(--muted); }
.live { width: 8px; height: 8px; border-radius: 50%; background: #5ee08a; box-shadow: 0 0 0 0 rgba(94, 224, 138, .7); animation: livePulse 2s infinite; }
@keyframes livePulse { 70% { box-shadow: 0 0 0 9px rgba(94, 224, 138, 0); } 100% { box-shadow: 0 0 0 0 rgba(94, 224, 138, 0); } }
.rp-actions { display: flex; gap: 8px; flex-wrap: wrap; }
#rpCountry { max-width: 220px; padding: 8px 12px; border-radius: 999px; border: 1px solid var(--glass-line); background: #24366b; color: #fff; font: inherit; font-size: .8rem; }
.rp-actions button {
    padding: 8px 14px; border-radius: 999px;
    border: 1px solid var(--glass-line); background: rgba(255, 255, 255, .12);
    color: var(--text); font: inherit; font-size: .8rem; cursor: pointer;
    transition: background .25s ease, transform .25s var(--ease);
}
.rp-actions button:hover { background: rgba(255, 255, 255, .24); }
.rp-actions button:active { transform: scale(.95); }
.rp-actions button.busy { opacity: .6; pointer-events: none; }
.rp-actions button.busy::before { content: ""; display: inline-block; width: 10px; height: 10px; margin-right: 6px; border: 2px solid #fff; border-right-color: transparent; border-radius: 50%; animation: spin .7s linear infinite; vertical-align: -1px; }
.rp-actions .x { padding: 8px 12px; }

.rp-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-top: 16px; }
.rp-stat {
    padding: 11px 14px; border-radius: 16px;
    background: rgba(255, 255, 255, .1); border: 1px solid rgba(255, 255, 255, .16);
    animation: statIn .8s var(--ease) calc(var(--i, 0) * 70ms) both;
}
@keyframes statIn { from { opacity: 0; transform: translateY(14px); filter: blur(8px); } to { opacity: 1; transform: none; filter: none; } }
.rp-stat small { display: block; font-size: .6rem; letter-spacing: .13em; text-transform: uppercase; color: var(--muted); }
.rp-stat b { display: block; margin-top: 4px; font-size: 1.45rem; font-weight: 300; font-variant-numeric: tabular-nums; }
.rp-stat span { display: block; margin-top: 1px; font-size: .72rem; color: var(--muted); }

.rp-tools { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin: 14px 0 10px; }
.rp-chips { display: flex; gap: 6px; flex-wrap: wrap; }
.rp-chips button {
    padding: 5px 12px; border-radius: 999px; font: inherit; font-size: .74rem;
    background: transparent; color: var(--text); border: 1px solid var(--glass-line); cursor: pointer;
    transition: background .25s ease, color .25s ease;
}
.rp-chips button:hover { background: rgba(255, 255, 255, .16); }
.rp-chips button.on { background: #fff; color: #24366b; font-weight: 600; border-color: #fff; }
#rpFilter {
    width: 190px; padding: 7px 14px; border-radius: 999px; outline: 0;
    border: 1px solid var(--glass-line); background: rgba(255, 255, 255, .12);
    color: var(--text); font: inherit; font-size: .82rem;
    transition: background .3s ease, width .5s var(--ease);
}
#rpFilter:focus { background: rgba(255, 255, 255, .22); width: 240px; }
#rpFilter::placeholder { color: var(--muted); }

.rp-tablewrap { flex: 1; overflow: auto; border-radius: 16px; border: 1px solid rgba(255, 255, 255, .14); background: rgba(10, 22, 74, .22); scrollbar-width: thin; scrollbar-color: rgba(255, 255, 255, .35) transparent; }
.rp-table { width: 100%; min-width: 940px; border-collapse: collapse; font-size: .84rem; }
.rp-table th {
    position: sticky; top: 0; z-index: 2;
    padding: 11px 12px; text-align: right; white-space: nowrap;
    font-size: .64rem; font-weight: 500; letter-spacing: .12em; text-transform: uppercase;
    color: var(--muted); background: rgba(28, 46, 120, .92); cursor: pointer; user-select: none;
    transition: color .2s ease;
}
.rp-table th:hover, .rp-table th.sorted { color: #fff; }
.rp-table th.l, .rp-table td.l { text-align: left; }
.rp-table th .ar { display: inline-block; width: 1em; opacity: .9; }
.rp-table td { padding: 9px 12px; text-align: right; border-top: 1px solid rgba(255, 255, 255, .08); font-variant-numeric: tabular-nums; white-space: nowrap; }
.rp-table tbody tr { cursor: pointer; animation: rowIn .55s var(--ease) calc(var(--i, 0) * 14ms) both; transition: background .2s ease; }
.rp-table tbody tr:hover { background: rgba(255, 255, 255, .13); }
@keyframes rowIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
.rp-table .rk { color: var(--muted); width: 38px; }
.rp-table .nm { font-weight: 500; }
.rp-table .dv { color: var(--muted); font-size: .76rem; }
.rp-pill { display: inline-block; min-width: 54px; padding: 3px 10px; border-radius: 999px; text-align: center; font-weight: 500; }
.rp-hum { display: inline-flex; align-items: center; gap: 8px; }
.rp-hum i { display: block; width: 46px; height: 4px; border-radius: 4px; background: rgba(255, 255, 255, .2); overflow: hidden; }
.rp-hum i::after { content: ""; display: block; height: 100%; width: var(--w); border-radius: 4px; background: linear-gradient(90deg, #7fe0ff, #fff); }
.rp-msg { margin-top: 10px; padding: 8px 12px; border-radius: 12px; font-size: .8rem; background: rgba(255, 120, 120, .22); border: 1px solid rgba(255, 160, 160, .4); }
.rp-msg[hidden] { display: none; }

@media (max-width: 700px) {
    .report { padding: 0; }
    .rp-card { height: 100vh; border-radius: 0; padding: 16px 14px 10px; }
    .rp-title h2 { font-size: 1.1rem; }
    #rpFilter, #rpFilter:focus { width: 100%; }
    .suggest { min-width: 0; }
}

/* ===== Rain atmosphere ===== */
.haze {
    position: fixed; inset: 0; z-index: 1; pointer-events: none;
    background:
        radial-gradient(130% 80% at 50% 125%, rgba(8, 18, 70, .34), transparent 62%),
        radial-gradient(90% 60% at 50% -10%, rgba(255, 255, 255, .08), transparent 70%);
    opacity: 0;
    transition: opacity 1.4s ease;
}
body[data-theme="rain"] .haze, body[data-theme="storm"] .haze { opacity: 1; }
body[data-theme="storm"] .haze { filter: brightness(.85); }

    </style>
</head>
<body data-theme="<?= h($theme) ?>">
<div id="loadbar"></div>
<div class="bg" aria-hidden="true"></div>
<div class="haze" aria-hidden="true"></div>
<canvas id="fx" aria-hidden="true"></canvas>

<div id="app" class="app" data-tz="<?= h($tz) ?>" data-unit="<?= h($unit) ?>" data-lightning="<?= $lightning ? '1' : '0' ?>" data-rain="<?= (int)$rainLevel ?>">

    <?php if ($wx !== null && $theme === 'night'): ?>
    <div class="stars" aria-hidden="true">
        <?php for ($s = 0; $s < 28; $s++): ?>
            <i style="left: <?= mt_rand(2, 98) ?>%; top: <?= mt_rand(2, 62) ?>%; --t: <?= mt_rand(0, 30) / 10 ?>s"></i>
        <?php endfor; ?>
    </div>
    <?php endif; ?>

    <!-- Top bar -->
    <header class="topbar">
        <a class="logo reveal" style="--d:.05s" href="./" data-nav>
            <span class="logo-mark">◐</span>
            <span>Weather Forecast</span>
        </a>

        <?php if ($wx !== null): ?>
        <div class="clock reveal" style="--d:.15s">
            <span id="clock"><?= h($timeTxt) ?></span>
            <small>Local time</small>
        </div>
        <div class="date reveal" style="--d:.2s">
            <span><?= h($dateTxt) ?></span>
            <small><?= h($yearTxt) ?></small>
        </div>
        <?php endif; ?>

        <form class="search reveal" style="--d:.25s" method="get" action="">
            <input type="hidden" name="unit" value="<?= h($unit) ?>">
            <input type="text" name="city" id="cityInput" placeholder="Search city…" autocomplete="off" aria-label="City name" role="combobox" aria-autocomplete="list" aria-controls="suggest" aria-expanded="false">
            <button type="submit">Search</button>
            <button type="button" id="geoBtn" class="ghost" title="Use my location" aria-label="Use my location">◎</button>
            <div class="suggest" id="suggest" role="listbox" hidden></div>
        </form>

        <button type="button" class="rp-btn reveal" style="--d:.28s" data-open-report>📊 Live report</button>

        <div class="units reveal" style="--d:.3s" role="group" aria-label="Unit">
            <a data-nav href="<?= h(qs(['unit' => 'c'])) ?>" class="<?= $unit === 'c' ? 'on' : '' ?>">°C</a>
            <a data-nav href="<?= h(qs(['unit' => 'f'])) ?>" class="<?= $unit === 'f' ? 'on' : '' ?>">°F</a>
        </div>
    </header>

    <?php if ($error !== ''): ?>
        <p class="notice reveal" style="--d:.3s"><?= h($error) ?></p>
    <?php endif; ?>

    <?php if ($wx !== null): ?>
    <main class="stage">

        <!-- Left -->
        <section class="left">
            <h1>
                <span class="line reveal" style="--d:.25s"><?= h($line1) ?></span>
                <span class="line sub reveal" style="--d:.4s"><?= h($line2) ?></span>
            </h1>
            <p class="desc reveal" style="--d:.55s"><?= h($desc) ?></p>

            <div class="days">
                <?php foreach ($nextDays as $i => $d): ?>
                    <div class="day reveal" style="--d: <?= number_format(0.7 + 0.1 * $i, 2, '.', '') ?>s">
                        <div class="day-temp"><span class="cnt" data-to="<?= (int)$d['hi'] ?>" data-from="0" data-dur="1400" data-delay="<?= 900 + $i * 120 ?>"><?= (int)$d['hi'] ?></span>°</div>
                        <div class="day-name"><?= h($d['icon']) ?> <?= h($d['label']) ?> · low <?= (int)$d['lo'] ?>°</div>
                        <div class="bar"><i style="--w: <?= (int)$d['bar'] ?>%"></i></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="widgets reveal" style="--d:.98s">
                <div class="donut" title="Humidity">
                    <svg viewBox="0 0 80 80" aria-hidden="true">
                        <defs>
                            <linearGradient id="dg" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0" stop-color="#7fe0ff"/>
                                <stop offset="1" stop-color="#ffe27a"/>
                            </linearGradient>
                        </defs>
                        <circle class="trk" cx="40" cy="40" r="32"/>
                        <circle class="val" cx="40" cy="40" r="32" pathLength="100" style="--v: <?= (int)$hum ?>"/>
                    </svg>
                    <b><span><span class="cnt" data-to="<?= (int)$hum ?>" data-from="0" data-dur="1800" data-delay="1400"><?= (int)$hum ?></span>%</span><small>Humidity</small></b>
                </div>
                <div class="uv">
                    <div class="uv-top"><span>UV index <b><?= h($uv) ?></b></span><em><?= h($uvLabel) ?></em></div>
                    <div class="uv-bar"><i style="--p: <?= (int)$uvPct ?>%"></i></div>
                </div>
            </div>
        
        </section>

        <!-- Center object -->
        <div class="hero" aria-hidden="true">
            <div class="hero-in">
                <div class="float">
                <?php if ($code <= 1 && $isDay): ?>
                    <div class="sun"></div>
                <?php elseif ($code <= 1): ?>
                    <div class="moon"></div>
                <?php else: ?>
                    <?php if ($code === 2): ?>
                        <div class="<?= $isDay ? 'sun' : 'moon' ?> mini"></div>
                    <?php endif; ?>
<div class="cloudbox">
  <canvas id="cloudGL" class="cloud-gl" width="760" height="427"></canvas>
  <svg class="cloud-svg" viewBox="0 0 640 360" xmlns="http://www.w3.org/2000/svg">
    <defs>
    <linearGradient id="cg" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#ffffff"/>
      <stop offset=".6" stop-color="#ffffff"/>
      <stop offset="1" stop-color="#c3d3ee"/>
    </linearGradient>
    <g id="cshape" fill="url(#cg)">
      <ellipse cx="320" cy="238" rx="235" ry="52"/>
      <circle cx="140" cy="228" r="62"/>
      <circle cx="208" cy="182" r="80"/>
      <circle cx="318" cy="142" r="98"/>
      <circle cx="430" cy="176" r="84"/>
      <circle cx="505" cy="226" r="64"/>
      <circle cx="262" cy="200" r="78"/>
      <circle cx="378" cy="208" r="74"/>
    </g>
    <filter id="cloudFx" x="-25%" y="-35%" width="150%" height="170%" color-interpolation-filters="sRGB">
      <feTurbulence type="fractalNoise" baseFrequency="0.010 0.015" numOctaves="3" seed="11" result="n">
        <animate attributeName="baseFrequency" dur="24s" values="0.010 0.015;0.0125 0.0175;0.010 0.015" repeatCount="indefinite"/>
      </feTurbulence>
      <feDisplacementMap in="SourceGraphic" in2="n" scale="70" xChannelSelector="R" yChannelSelector="G" result="d"/>
      <feGaussianBlur in="d" stdDeviation="2.6" result="b"/>
      <feTurbulence type="fractalNoise" baseFrequency="0.016" numOctaves="3" seed="4" result="n2"/>
      <feDiffuseLighting in="n2" lighting-color="#ffffff" surfaceScale="2.6" diffuseConstant="1.32" result="l">
        <feDistantLight azimuth="235" elevation="58"/>
      </feDiffuseLighting>
      <feComposite in="l" in2="b" operator="in" result="lit"/>
      <feBlend in="b" in2="lit" mode="multiply"/>
    </filter>
    <filter id="cloudHalo" x="-35%" y="-45%" width="170%" height="190%">
      <feTurbulence type="fractalNoise" baseFrequency="0.010 0.015" numOctaves="3" seed="11" result="n"/>
      <feDisplacementMap in="SourceGraphic" in2="n" scale="96" xChannelSelector="R" yChannelSelector="G" result="d"/>
      <feGaussianBlur in="d" stdDeviation="16"/>
    </filter>
  </defs>
    <g class="cloud-fallback">
      <use href="#cshape" filter="url(#cloudHalo)" opacity=".7"/>
      <use href="#cshape" filter="url(#cloudFx)"/>
    </g>
    <g class="bolts"></g>
  </svg>
</div>

                <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right -->
        <section class="right">
            <div class="temp reveal" style="--d:.35s"><span class="cnt" data-to="<?= (int)$temp ?>" data-from="<?= (int)$temp - ($unit === 'f' ? 32 : 18) ?>" data-dur="2000" data-delay="450"><?= (int)$temp ?></span><sup>°</sup></div>
            <div class="place reveal" style="--d:.5s"><?= h($placeLabel) ?></div>
            <div class="chip reveal" style="--d:.6s"><?= wx_icon($code, $isDay) ?> <?= h($line1) ?></div>

            <ul class="metrics reveal" style="--d:.72s">
                <li><b><span class="cnt" data-to="<?= (int)$hum ?>" data-from="0" data-dur="1500" data-delay="900"><?= (int)$hum ?></span>%</b><span>Humidity</span></li>
                <li><b><span class="cnt" data-to="<?= (int)$wind ?>" data-from="0" data-dur="1500" data-delay="950"><?= (int)$wind ?></span> <small><?= h($wUnit) ?></small></b><span>Wind <?= h($windDir) ?></span></li>
                <li><b><span class="cnt" data-to="<?= h($uv) ?>" data-from="0" data-dec="1" data-dur="1500" data-delay="1000"><?= h($uv) ?></span></b><span>UV index</span></li>
                <li><b><span class="cnt" data-to="<?= (int)$rainP ?>" data-from="0" data-dur="1500" data-delay="1050"><?= (int)$rainP ?></span>%</b><span>Rain chance</span></li>
            </ul>

            <?php if ($aqi !== null): ?>
            <div class="aqi reveal" style="--d:1.05s; --c: <?= h($aqInfo[1]) ?>">
                <div class="aqi-top">
                    <b><?= $aqi ?></b>
                    <div><small>Air quality (US AQI)</small><strong><?= h($aqInfo[0]) ?></strong></div>
                </div>
                <div class="aqi-bar"><i style="left: <?= (int)round(min($aqi, 300) / 3) ?>%"></i></div>
                <p><?= h($aqInfo[2]) ?></p>
                <ul>
                    <?php foreach (['pm2_5' => 'PM2.5', 'pm10' => 'PM10', 'ozone' => 'Ozone', 'nitrogen_dioxide' => 'NO₂'] as $key => $label): ?>
                        <li><b><?= isset($air[$key]) ? (int)round($air[$key]) : '–' ?></b><span><?= h($label) ?> µg/m³</span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </section>
    </main>

    <section class="wave reveal" style="--d:.9s">
        <div class="wave-title">Next 24 hours · <?= h($uSym) ?></div>
        <div class="wave-scroll"><?= wave_svg($waveTemps, $waveTimes) ?></div>
    </section>
    <?php endif; ?>

    <footer class="foot">Data: Open-Meteo.com · Air quality: CAMS via Open-Meteo</footer>

    <script type="application/json" id="distData"><?= $distJson ?></script>
</div>

<div id="report" class="report" hidden role="dialog" aria-modal="true" aria-label="Districts live report">
    <div class="rp-back" data-close></div>
    <div class="rp-card">
        <header class="rp-head">
            <div class="rp-title">
                <h2 id="rpTitle">Bangladesh · 64 Districts</h2>
                <p><i class="live"></i><span id="rpUpdated">Live data</span></p>
            </div>
            <div class="rp-actions">
                <select id="rpCountry" aria-label="Country"></select>
                <button type="button" id="rpRefresh">↻ Refresh</button>
                <button type="button" id="rpPdf">⬇ PDF</button>
                <button type="button" id="rpClose" class="x" aria-label="Close" data-close>✕</button>
            </div>
        </header>
        <div class="rp-stats" id="rpStats"></div>
        <div class="rp-tools">
            <div class="rp-chips" id="rpChips"></div>
            <input id="rpFilter" type="search" placeholder="Filter district…" autocomplete="off" aria-label="Filter district">
        </div>
        <div class="rp-tablewrap">
            <table class="rp-table">
                <thead><tr id="rpHead"></tr></thead>
                <tbody id="rpBody"></tbody>
            </table>
        </div>
        <p class="rp-msg" id="rpMsg" hidden></p>
    </div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script>
(function () {
    'use strict';

    var body   = document.body;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var coarse = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;

    function $(sel, root) { return (root || document).querySelector(sel); }
    function rand(a, b) { return a + Math.random() * (b - a); }
    function easeOut(t) { return 1 - Math.pow(1 - t, 4); }
    function app() { return document.getElementById('app'); }

    /* =========================================================
       1. Count-up numbers  (9 -> 27 style, like the video)
       ========================================================= */
    function runCounts(root) {
        var els = root.querySelectorAll('.cnt');
        Array.prototype.forEach.call(els, function (el) {
            var to    = parseFloat(el.dataset.to);
            var from  = parseFloat(el.dataset.from || 0);
            var dur   = parseFloat(el.dataset.dur || 1500);
            var delay = parseFloat(el.dataset.delay || 0);
            var dec   = parseInt(el.dataset.dec || 0, 10);
            var suf   = el.dataset.suf || '';
            if (isNaN(to)) return;
            if (reduce) { el.textContent = to.toFixed(dec) + suf; return; }

            el.textContent = from.toFixed(dec) + suf;
            var t0 = null;
            function step(ts) {
                if (!el.isConnected) return;
                if (t0 === null) t0 = ts + delay;
                var p = Math.min(Math.max((ts - t0) / dur, 0), 1);
                el.textContent = (from + (to - from) * easeOut(p)).toFixed(dec) + suf;
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        });
    }

    /* =========================================================
       2. Live clock (city local time)
       ========================================================= */
    var clockTimer = null;
    function startClock() {
        clearInterval(clockTimer);
        var clock = $('#clock');
        var a = app();
        if (!clock || !a) return;
        var tz = a.dataset.tz;
        function tick() {
            try {
                clock.textContent = new Intl.DateTimeFormat('en-GB', {
                    timeZone: tz, hour: '2-digit', minute: '2-digit', hour12: false
                }).format(new Date());
            } catch (e) { /* server time thakbe */ }
        }
        tick();
        clockTimer = setInterval(tick, 15000);
    }

    /* =========================================================
       3. Lightning bolts inside the cloud
       ========================================================= */
    var boltTimer = null;
    var SVGNS = 'http://www.w3.org/2000/svg';

    function bolt(x0, y0, len) {
        var pts = [[x0, y0]], x = x0, y = y0, segs = 9;
        for (var i = 0; i < segs; i++) {
            x += rand(-20, 20);
            y += (len / segs) * rand(.8, 1.25);
            pts.push([x, y]);
        }
        var d = 'M' + pts.map(function (p) { return p[0].toFixed(1) + ' ' + p[1].toFixed(1); }).join(' L');
        // branch
        var b = pts[4], bx = b[0], by = b[1], bd = 'M' + bx.toFixed(1) + ' ' + by.toFixed(1);
        for (var j = 0; j < 4; j++) {
            bx += rand(6, 22) * (Math.random() < .5 ? -1 : 1);
            by += rand(10, 20);
            bd += ' L' + bx.toFixed(1) + ' ' + by.toFixed(1);
        }
        return d + ' ' + bd;
    }

    function fireBolts() {
        var g = $('.bolts');
        var hero = $('.hero-in');
        if (!g) return;
        g.innerHTML = '';
        var n = 1 + Math.floor(rand(0, 2.99));
        for (var i = 0; i < n; i++) {
            var d = bolt(rand(190, 450), rand(215, 245), rand(90, 150));
            ['bolt-glow', 'bolt-core'].forEach(function (cls) {
                var p = document.createElementNS(SVGNS, 'path');
                p.setAttribute('d', d);
                p.setAttribute('class', cls);
                g.appendChild(p);
            });
        }
        CL.flash = 1;
        CL.fx = (rand(190, 450) / 640 * 2 - 1) * (16 / 9) * .56;
        CL.fy = -.1;
        g.classList.remove('on');
        void g.getBoundingClientRect();          // restart animation
        g.classList.add('on');
        if (hero) hero.classList.add('zap');
        body.classList.add('flash');
        setTimeout(function () { body.classList.remove('flash'); }, 90);
        setTimeout(function () { if (hero) hero.classList.remove('zap'); }, 280);
    }

    function scheduleBolts() {
        clearTimeout(boltTimer);
        var a = app();
        if (!a || a.dataset.lightning !== '1' || reduce) return;
        boltTimer = setTimeout(function loop() {
            if (!$('.bolts')) return;
            fireBolts();
            boltTimer = setTimeout(loop, rand(2600, 5600));
        }, 2400);   // pehla bolt cloud ashar por
    }

    /* =========================================================
       4. Rain on glass / snow  (canvas)
       ========================================================= */
    var canvas = $('#fx');
    var ctx = canvas ? canvas.getContext('2d') : null;
    var dpr = Math.min(window.devicePixelRatio || 1, 2);
    var W = 0, H = 0, mode = null, level = 2, raf = 0, last = 0, frameNo = 0;
    var layers = [[], [], []], drops = [], tiny = [], flakes = [], bokeh = [];
    var colA = [138, 166, 220], colB = [74, 104, 180];
    var sDark = 'rgba(30,50,130,.42)', sLight = 'rgba(190,210,255,.55)';
    var cc = document.createElement('canvas').getContext('2d');
    var DENS = { streak: [.5, .8, 1.2, 1.9], drop: [.6, .8, 1, 1.35], tiny: [.5, .8, 1, 1.3] };

    function parseColor(str) {
        cc.fillStyle = '#000';
        cc.fillStyle = str;
        var s = cc.fillStyle;
        if (s.charAt(0) === '#') return [parseInt(s.substr(1, 2), 16), parseInt(s.substr(3, 2), 16), parseInt(s.substr(5, 2), 16)];
        var m = s.match(/[\d.]+/g) || [138, 166, 220];
        return [+m[0], +m[1], +m[2]];
    }
    function updateColors() {
        var cs = getComputedStyle(body);
        colA = parseColor(cs.getPropertyValue('--a'));
        colB = parseColor(cs.getPropertyValue('--b'));
        // glass bead refracts the scene upside-down: darker on top, lighter at the bottom
        sDark  = 'rgba(' + Math.round(colB[0] * .55) + ',' + Math.round(colB[1] * .6) + ',' + Math.round(colB[2] * .85) + ',.46)';
        sLight = 'rgba(' + Math.min(255, colA[0] + 70) + ',' + Math.min(255, colA[1] + 60) + ',' + Math.min(255, colA[2] + 40) + ',.62)';
    }

    function resizeFx() {
        if (!canvas) return;
        W = window.innerWidth; H = window.innerHeight;
        canvas.width = W * dpr; canvas.height = H * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        buildParticles();
    }

    function newDrop(anywhere) {
        return {
            x: rand(0, W),
            y: anywhere ? rand(0, H) : rand(-30, H * .25),
            r: Math.pow(Math.random(), 1.7) * 12 + 2.6,
            v: 0, sliding: false, ty: 0, ta: 0, run: 0
        };
    }

    function buildParticles() {
        layers = [[], [], []]; drops = []; tiny = []; flakes = []; bokeh = [];
        var area = W * H, lv = Math.max(0, Math.min(3, level));
        if (mode === 'rain' || mode === 'storm') {
            var ns = Math.round(area / 15000 * DENS.streak[lv]);
            for (var i = 0; i < ns; i++) {
                var z = Math.random();
                var li = z < .45 ? 0 : (z < .8 ? 1 : 2);
                layers[li].push({ x: rand(0, W + 120), y: rand(0, H), k: .35 + z * .65 });
            }
            for (var j = 0; j < Math.round(area / 15000 * DENS.drop[lv]); j++) drops.push(newDrop(true));
            for (var k = 0; k < Math.round(area / 4200 * DENS.tiny[lv]); k++) tiny.push({ x: rand(0, W), y: rand(0, H), r: rand(.8, 2.6) });
            // big out-of-focus drops (like the video)
            for (var b = 0; b < Math.round(9 * DENS.drop[lv]); b++) bokeh.push({ x: rand(0, W), y: rand(0, H), r: rand(16, 38), a: rand(.05, .11) });
        } else if (mode === 'snow') {
            for (var s = 0; s < Math.round(W / 9); s++) {
                flakes.push({ x: rand(0, W), y: rand(0, H), r: rand(1, 3.8), v: rand(.4, 1.5), p: rand(0, 6.28) });
            }
        }
    }

    function drawBokeh() {
        for (var i = 0; i < bokeh.length; i++) {
            var b = bokeh[i];
            var g = ctx.createRadialGradient(b.x - b.r * .2, b.y - b.r * .25, b.r * .1, b.x, b.y, b.r);
            g.addColorStop(0, 'rgba(255,255,255,' + (b.a * .5).toFixed(3) + ')');
            g.addColorStop(.75, 'rgba(255,255,255,' + (b.a * .25).toFixed(3) + ')');
            g.addColorStop(.93, 'rgba(255,255,255,' + b.a.toFixed(3) + ')');
            g.addColorStop(1, 'rgba(255,255,255,0)');
            ctx.fillStyle = g;
            ctx.beginPath(); ctx.arc(b.x, b.y, b.r, 0, 6.2832); ctx.fill();
        }
    }

    function drawDrop(d) {
        var r = d.r, x = d.x, y = d.y;
        // wet trail behind a sliding drop
        if (d.ta > 0) {
            var tg = ctx.createLinearGradient(0, d.ty, 0, y);
            tg.addColorStop(0, 'rgba(255,255,255,0)');
            tg.addColorStop(1, 'rgba(255,255,255,' + (.085 * d.ta).toFixed(3) + ')');
            ctx.strokeStyle = tg;
            ctx.lineWidth = Math.max(1, r * .3);
            ctx.lineCap = 'round';
            ctx.beginPath(); ctx.moveTo(x, d.ty); ctx.lineTo(x, y); ctx.stroke();
        }
        // refracted body: scene is flipped inside the bead
        var g = ctx.createLinearGradient(0, y - r, 0, y + r);
        g.addColorStop(0, sDark);
        g.addColorStop(.55, 'rgba(255,255,255,.07)');
        g.addColorStop(1, sLight);
        ctx.fillStyle = g;
        ctx.beginPath(); ctx.arc(x, y, r, 0, 6.2832); ctx.fill();
        // dark upper-left edge, bright lower-right rim
        ctx.lineWidth = Math.max(.8, r * .16);
        ctx.strokeStyle = 'rgba(14,28,96,.38)';
        ctx.beginPath(); ctx.arc(x, y, r - ctx.lineWidth * .5, Math.PI * .72, Math.PI * 1.72); ctx.stroke();
        ctx.strokeStyle = 'rgba(255,255,255,.42)';
        ctx.beginPath(); ctx.arc(x, y, r - ctx.lineWidth * .5, -Math.PI * .28, Math.PI * .72); ctx.stroke();
        // specular highlights
        ctx.fillStyle = 'rgba(255,255,255,.92)';
        ctx.beginPath(); ctx.ellipse(x - r * .34, y - r * .4, r * .22, r * .13, -.65, 0, 6.2832); ctx.fill();
        if (r > 5) {
            ctx.fillStyle = 'rgba(255,255,255,.45)';
            ctx.beginPath(); ctx.arc(x + r * .38, y + r * .42, r * .1, 0, 6.2832); ctx.fill();
        }
    }

    function drawRain(dt, t) {
        ctx.clearRect(0, 0, W, H);

        drawBokeh();

        // tiny droplets (cheap: one path) + their little glints
        ctx.fillStyle = 'rgba(255,255,255,.2)';
        ctx.beginPath();
        for (var i = 0; i < tiny.length; i++) {
            ctx.moveTo(tiny[i].x + tiny[i].r, tiny[i].y);
            ctx.arc(tiny[i].x, tiny[i].y, tiny[i].r, 0, 6.2832);
        }
        ctx.fill();
        ctx.fillStyle = 'rgba(255,255,255,.7)';
        ctx.beginPath();
        for (var q = 0; q < tiny.length; q++) {
            if (tiny[q].r < 1.4) continue;
            ctx.moveTo(tiny[q].x - tiny[q].r * .3 + 1, tiny[q].y - tiny[q].r * .35);
            ctx.arc(tiny[q].x - tiny[q].r * .3, tiny[q].y - tiny[q].r * .35, Math.max(.5, tiny[q].r * .25), 0, 6.2832);
        }
        ctx.fill();

        // glass drops that sometimes run down
        for (var j = 0; j < drops.length; j++) {
            var d = drops[j];
            if (!d.sliding && d.r > 6 && Math.random() < .0009 * d.r * dt * (level >= 2 ? 1.4 : 1)) {
                d.sliding = true; d.v = .3; d.ty = d.y; d.ta = 1; d.run = rand(40, 280);
            }
            if (d.sliding) {
                d.v = Math.min(d.v * Math.pow(1.04, dt) + .02 * dt, 2.4 + d.r * .12);
                d.y += d.v * dt;
                d.x += Math.sin(d.y * .05) * .12 * dt;
                d.r = Math.max(3, d.r - .0016 * dt);
                if (d.y - d.ty > d.run) d.v *= Math.pow(.9, dt);
                if (d.v < .06 && d.y - d.ty > d.run) d.sliding = false;
            } else if (d.ta > 0) {
                d.ta -= .004 * dt;
            }
            if (d.y - d.r > H) drops[j] = newDrop(false);
            else drawDrop(d);
        }

        // falling rain in 3 depth layers (far = thin/slow, near = long/fast)
        var gust = .13 + .05 * Math.sin(t / 2300) + (level >= 3 ? .05 : 0);
        ctx.lineCap = 'round';
        for (var L = 0; L < 3; L++) {
            var arr = layers[L];
            ctx.strokeStyle = 'rgba(255,255,255,' + [.13, .2, .3][L] + ')';
            ctx.lineWidth = [.7, 1.1, 1.6][L];
            ctx.beginPath();
            for (var k = 0; k < arr.length; k++) {
                var s = arr[k];
                var len = (16 + 34 * s.k), v = (14 + 24 * s.k) * dt;
                ctx.moveTo(s.x, s.y);
                ctx.lineTo(s.x - len * gust, s.y + len);
                s.y += v; s.x -= v * gust;
                if (s.y > H + 10) { s.y = -len; s.x = rand(0, W + 140); }
            }
            ctx.stroke();
        }
    }

    function drawSnow(dt, t) {
        ctx.clearRect(0, 0, W, H);
        ctx.fillStyle = 'rgba(255,255,255,.88)';
        for (var i = 0; i < flakes.length; i++) {
            var f = flakes[i];
            f.y += f.v * dt;
            f.x += Math.sin(t / 900 + f.p) * .45 * dt;
            if (f.y > H + 6) { f.y = -6; f.x = rand(0, W); }
            ctx.beginPath(); ctx.arc(f.x, f.y, f.r, 0, 6.2832); ctx.fill();
        }
    }

    function loop(t) {
        if (!mode) { raf = 0; return; }
        var dt = Math.min((t - last) / 16.667, 3) || 1;
        last = t;
        if (frameNo++ % 20 === 0) updateColors();
        if (mode === 'snow') drawSnow(dt, t); else drawRain(dt, t);
        raf = requestAnimationFrame(loop);
    }

    function setMode(theme, lv) {
        if (!canvas) return;
        var next = (theme === 'rain' || theme === 'storm') ? 'rain' : (theme === 'snow' ? 'snow' : null);
        if (reduce) next = null;
        lv = isNaN(lv) ? 2 : lv;
        if (next === mode && lv === level) return;
        mode = next; level = lv;
        if (mode) {
            updateColors();
            if (!W) resizeFx(); else buildParticles();
            canvas.classList.add('on');
            if (!raf) { last = performance.now(); raf = requestAnimationFrame(loop); }
        } else {
            canvas.classList.remove('on');
            setTimeout(function () { if (!mode && ctx) ctx.clearRect(0, 0, W, H); }, 1000);
        }
    }

    /* =========================================================
       4b. Volumetric cloud (WebGL shader, light + shadow)
       ========================================================= */
    var FRAG = `precision highp float;
uniform vec2 uRes; uniform float uTime; uniform vec3 uLit; uniform vec3 uShade; uniform float uDark; uniform float uFlash; uniform vec2 uFlashPos;
float hash(vec2 p){ p=fract(p*vec2(123.34,456.21)); p+=dot(p,p+45.32); return fract(p.x*p.y); }
float noise(vec2 p){ vec2 i=floor(p),f=fract(p); f=f*f*(3.-2.*f);
  return mix(mix(hash(i),hash(i+vec2(1,0)),f.x),mix(hash(i+vec2(0,1)),hash(i+vec2(1,1)),f.x),f.y); }
float fbm(vec2 p){ float v=0.,a=.5; mat2 m=mat2(1.55,1.1,-1.1,1.55); for(int i=0;i<4;i++){ v+=a*noise(p); p=m*p; a*=.5; } return v; }
float blob(vec2 p, vec2 c, vec2 r){ vec2 d=(p-c)/r; return exp(-dot(d,d)*2.2); }
float bil(vec2 p){ float n=fbm(p); return 1.-abs(2.*n-1.); }
float dens(vec2 p){
  float t=uTime*.025;
  float s = blob(p,vec2(0.,-.02),vec2(.80,.17))*1.2
          + blob(p,vec2(-.52,-.02),vec2(.32,.2))
          + blob(p,vec2(.55,-.03),vec2(.32,.2))
          + blob(p,vec2(-.30,.14),vec2(.30,.26))
          + blob(p,vec2(.26,.18),vec2(.34,.30))
          + blob(p,vec2(-.02,.30),vec2(.26,.25))
          + blob(p,vec2(-.62,-.07),vec2(.18,.12))
          + blob(p,vec2(.72,-.06),vec2(.18,.12))
          + blob(p,vec2(.42,.34),vec2(.16,.16))
          + blob(p,vec2(-.36,.34),vec2(.15,.15));
  float n  = bil(p*2.6+vec2(t,-t*.5));
  float n2 = bil(p*7.5+vec2(-t*1.3,t*.8));
  float n3 = fbm(p*13.0+vec2(t*2.,-t));
  float env = smoothstep(.04,.55,s);
  float d = s + env*((n-.55)*1.15 + (n2-.55)*.80 + (n3-.5)*.34) - .46;
  d += smoothstep(.85,1.5,s)*.55;
  d *= smoothstep(-.20,-.04,p.y + (n-.5)*.10);
  return clamp(d*1.55,0.,1.25);
}
void main(){
  vec2 uv=(gl_FragCoord.xy/uRes)*2.-1.; uv.x*=uRes.x/uRes.y;
  vec2 p=uv*.56; p.y+=.04;
  float d=dens(p);
  if(d<.01){ gl_FragColor=vec4(0.); return; }
  vec2 L=normalize(vec2(-.55,.85));
  float acc=0.;
  for(int i=1;i<=6;i++){ acc+=dens(p+L*.055*float(i)); }
  float tr=exp(-acc*.95);
  float h=clamp(p.y*1.4+.5,0.,1.);
  vec3 col=mix(uShade, uLit, tr);
  col=mix(col, col*(.80+.2*h), .6);
  float rim=smoothstep(.6,.0,d)*tr;
  col+= rim*.28*uLit;
  col=mix(col, uShade*.7, uDark*smoothstep(.05,-.28,p.y)*d);
  float fd=length((p-uFlashPos)*vec2(1.,1.4));
  col+= vec3(.65,.75,1.)*uFlash*exp(-fd*fd*5.)*(.4+.6*d);
  float a=smoothstep(.0,.5,d);
  gl_FragColor=vec4(col*a,a);
}
`;
    var CPAL = {
        clear:  [[1, 1, 1],       [.72, .80, .93], 0],
        cloudy: [[.97, .98, 1],   [.60, .68, .84], .15],
        night:  [[.64, .70, .88], [.26, .31, .52], .2],
        rain:   [[1, 1, 1],       [.58, .66, .84], .28],
        storm:  [[.84, .87, .96], [.30, .35, .56], .75],
        fog:    [[.96, .97, .98], [.78, .82, .88], 0],
        snow:   [[1, 1, 1],       [.80, .86, .95], 0]
    };
    var CL = { c: null, gl: null, u: {}, ok: false, raf: 0, last: 0, t0: performance.now(),
               flash: 0, fx: .1, fy: -.1, lit: [1, 1, 1], shade: [.7, .78, .92], dark: .2 };

    function initCloud() {
        cancelAnimationFrame(CL.raf);
        CL.raf = 0; CL.ok = false;
        var c = $('#cloudGL');
        if (!c) return;
        var gl = null;
        try { gl = c.getContext('webgl', { alpha: true, premultipliedAlpha: true, antialias: false }); } catch (e) { gl = null; }
        if (!gl) return;
        function sh(type, src) {
            var o = gl.createShader(type);
            gl.shaderSource(o, src);
            gl.compileShader(o);
            return gl.getShaderParameter(o, gl.COMPILE_STATUS) ? o : null;
        }
        var vs = sh(gl.VERTEX_SHADER, 'attribute vec2 p;void main(){gl_Position=vec4(p,0.,1.);}');
        var fs = sh(gl.FRAGMENT_SHADER, FRAG);
        if (!vs || !fs) return;
        var pr = gl.createProgram();
        gl.attachShader(pr, vs); gl.attachShader(pr, fs); gl.linkProgram(pr);
        if (!gl.getProgramParameter(pr, gl.LINK_STATUS)) return;
        gl.useProgram(pr);
        var buf = gl.createBuffer();
        gl.bindBuffer(gl.ARRAY_BUFFER, buf);
        gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, 1, 1]), gl.STATIC_DRAW);
        var loc = gl.getAttribLocation(pr, 'p');
        gl.enableVertexAttribArray(loc);
        gl.vertexAttribPointer(loc, 2, gl.FLOAT, false, 0, 0);
        ['uRes', 'uTime', 'uLit', 'uShade', 'uDark', 'uFlash', 'uFlashPos'].forEach(function (n) { CL.u[n] = gl.getUniformLocation(pr, n); });
        gl.uniform2f(CL.u.uRes, c.width, c.height);
        CL.c = c; CL.gl = gl; CL.ok = true;
        var box = $('.cloudbox');
        if (box) box.classList.add('gl');
        var pal = CPAL[body.dataset.theme] || CPAL.cloudy;
        CL.lit = pal[0].slice(); CL.shade = pal[1].slice(); CL.dark = pal[2];
        CL.raf = requestAnimationFrame(cloudLoop);
    }

    function cloudLoop(now) {
        if (!CL.ok || !CL.c || !CL.c.isConnected) { CL.raf = 0; return; }
        CL.raf = requestAnimationFrame(cloudLoop);
        if (document.hidden || now - CL.last < 32) return;   // ~30fps is plenty for slow clouds
        var dt = Math.min((now - CL.last) / 16.67, 4);
        CL.last = now;
        var pal = CPAL[body.dataset.theme] || CPAL.cloudy;
        var k = 1 - Math.pow(.93, dt);
        for (var i = 0; i < 3; i++) {
            CL.lit[i]   += (pal[0][i] - CL.lit[i]) * k;
            CL.shade[i] += (pal[1][i] - CL.shade[i]) * k;
        }
        CL.dark += (pal[2] - CL.dark) * k;
        CL.flash *= Math.pow(.86, dt);
        var gl = CL.gl;
        gl.viewport(0, 0, CL.c.width, CL.c.height);
        gl.clearColor(0, 0, 0, 0);
        gl.clear(gl.COLOR_BUFFER_BIT);
        gl.uniform1f(CL.u.uTime, (now - CL.t0) / 1000 * 1.6 + 5);
        gl.uniform3f(CL.u.uLit, CL.lit[0], CL.lit[1], CL.lit[2]);
        gl.uniform3f(CL.u.uShade, CL.shade[0], CL.shade[1], CL.shade[2]);
        gl.uniform1f(CL.u.uDark, CL.dark);
        gl.uniform1f(CL.u.uFlash, CL.flash < .01 ? 0 : CL.flash);
        gl.uniform2f(CL.u.uFlashPos, CL.fx, CL.fy);
        gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
    }

    /* =========================================================
       5. Smooth mouse parallax
       ========================================================= */
    var tx = 0, ty = 0, cx = 0, cy = 0, pxRaf = 0;
    function parallax() {
        cx += (tx - cx) * .07;
        cy += (ty - cy) * .07;
        var l = $('.left'), r = $('.right'), h = $('.hero');
        if (l) l.style.transform = 'translate3d(' + (cx * -8).toFixed(2) + 'px,' + (cy * -5).toFixed(2) + 'px,0)';
        if (r) r.style.transform = 'translate3d(' + (cx * 8).toFixed(2) + 'px,' + (cy * 5).toFixed(2) + 'px,0)';
        if (h) h.style.transform = 'translate3d(' + (cx * 26).toFixed(2) + 'px,' + (cy * 16).toFixed(2) + 'px,0)';
        if (Math.abs(tx - cx) > .0004 || Math.abs(ty - cy) > .0004) pxRaf = requestAnimationFrame(parallax);
        else pxRaf = 0;
    }
    if (!coarse && !reduce) {
        window.addEventListener('pointermove', function (e) {
            tx = e.clientX / window.innerWidth - .5;
            ty = e.clientY / window.innerHeight - .5;
            if (!pxRaf) pxRaf = requestAnimationFrame(parallax);
        });
    }

    /* =========================================================
       6. Smooth page change (no hard reload)
       ========================================================= */
    var busy = false;

    function go(url, push) {
        if (busy) return;
        var a = app();
        if (!a) { window.location.href = url; return; }
        busy = true;
        var t0 = performance.now();
        body.classList.remove('loaded');
        body.classList.add('loading');
        a.classList.add('out');

        fetch(url, { credentials: 'same-origin' })
            .then(function (r) { if (!r.ok) throw new Error('bad'); return r.text(); })
            .then(function (html) {
                var doc  = new DOMParser().parseFromString(html, 'text/html');
                var next = doc.getElementById('app');
                if (!next) throw new Error('no app');
                var wait = Math.max(0, 420 - (performance.now() - t0));
                setTimeout(function () {
                    var cur = app();
                    cur.className = 'app';
                    cur.innerHTML = next.innerHTML;
                    ['tz', 'unit', 'lightning', 'rain'].forEach(function (k) { cur.dataset[k] = next.dataset[k]; });
                    body.dataset.theme = doc.body.dataset.theme;      // background color animates
                    document.title = doc.title;
                    if (push) history.pushState({}, '', url);
                    window.scrollTo(0, 0);
                    // parallax transform reset
                    tx = ty = cx = cy = 0;
                    body.classList.remove('loading');
                    body.classList.add('loaded');
                    init();
                    busy = false;
                }, wait);
            })
            .catch(function () { window.location.href = url; });
    }

    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('a[data-nav]') : null;
        if (a && !e.metaKey && !e.ctrlKey && !e.shiftKey && e.button === 0) {
            e.preventDefault();
            go(a.getAttribute('href'), true);
            return;
        }
        var g = e.target.closest ? e.target.closest('#geoBtn') : null;
        if (g) {
            if (!navigator.geolocation) { alert('This browser does not support location.'); return; }
            g.disabled = true;
            navigator.geolocation.getCurrentPosition(function (pos) {
                var q = new URLSearchParams({
                    lat: pos.coords.latitude.toFixed(4),
                    lon: pos.coords.longitude.toFixed(4),
                    name: 'Your location',
                    unit: app().dataset.unit || 'c'
                });
                go('?' + q.toString(), true);
            }, function () {
                g.disabled = false;
                alert('Location could not be found. Please check your browser permissions.');
            }, { timeout: 10000 });
        }
    });

    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f.classList || !f.classList.contains('search')) return;
        e.preventDefault();
        var q = new URLSearchParams(new FormData(f));
        if (!(q.get('city') || '').trim()) return;
        go('?' + q.toString(), true);
    });

    document.addEventListener('input', function (e) {
        if (!e.target || e.target.id !== 'cityFilter') return;
        var q = e.target.value.trim().toLowerCase();
        Array.prototype.forEach.call(document.querySelectorAll('.cities li'), function (li) {
            li.hidden = q !== '' && li.textContent.toLowerCase().indexOf(q) === -1;
        });
    });

    window.addEventListener('popstate', function () { go(location.href, false); });
    window.addEventListener('resize', function () { if (mode) resizeFx(); });

    /* =========================================================
       7. 64 districts data (page e embedded JSON)
       ========================================================= */
    var DIST = { all: [], rows: [], unit: 'c', wu: 'km/h', updated: '' };
    function loadDist() {
        var el = $('#distData');
        try { DIST = JSON.parse(el.textContent); } catch (e) { DIST = { all: [], rows: [], unit: 'c', wu: 'km/h', updated: '' }; }
    }
    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function unitNow() { var a = app(); return (a && a.dataset.unit) || 'c'; }
    function rowByName(n) {
        for (var i = 0; i < DIST.rows.length; i++) if (DIST.rows[i].name === n) return DIST.rows[i];
        return null;
    }

    /* =========================================================
       8. Search suggestions (districts + world cities)
       ========================================================= */
    var ALIAS = { chittagong: 'Chattogram', comilla: 'Cumilla', bogra: 'Bogura', jessore: 'Jashore', barisal: 'Barishal',
                  maulvibazar: 'Moulvibazar', nawabganj: 'Chapainawabganj', khagrachari: 'Khagrachhari', jhalakathi: 'Jhalokati',
                  netrakona: 'Netrokona', coxsbazar: "Cox's Bazar" };
    var sg = { items: [], local: [], idx: -1, timer: 0, seq: 0, q: '', loading: false };

    function sgBox() { return $('#suggest'); }
    function hideSg() {
        var b = sgBox(), i = $('#cityInput');
        if (b) b.hidden = true;
        if (i) i.setAttribute('aria-expanded', 'false');
        sg.idx = -1;
    }
    function hl(name, q) {
        var i = name.toLowerCase().indexOf(q);
        if (i < 0) return esc(name);
        return esc(name.slice(0, i)) + '<mark>' + esc(name.slice(i, i + q.length)) + '</mark>' + esc(name.slice(i + q.length));
    }
    function localMatches(q) {
        var names = DIST.all.map(function (a) { return a[0]; });
        var starts = [], inc = [], seen = {};
        function add(arr, a) { if (!seen[a[0]]) { seen[a[0]] = 1; arr.push(a); } }
        Object.keys(ALIAS).forEach(function (k) {
            if (k.indexOf(q) === 0) {
                DIST.all.forEach(function (a) { if (a[0] === ALIAS[k]) add(starts, a); });
            }
        });
        DIST.all.forEach(function (a) {
            var n = a[0].toLowerCase();
            if (n.indexOf(q) === 0) add(starts, a);
            else if (n.indexOf(q) > 0) add(inc, a);
        });
        return starts.concat(inc).slice(0, 6).map(function (a) {
            var r = rowByName(a[0]);
            return { t: 'd', name: a[0], sub: a[1] + ' division · Bangladesh', temp: r ? r.temp : null, icon: r ? r.icon : '' };
        });
    }
    function renderSg(remote) {
        var box = sgBox(), inp = $('#cityInput');
        if (!box) return;
        var items = sg.local.concat(remote || []);
        sg.items = items;
        var html = '';
        if (!items.length) {
            html = '<div class="sg-empty">' + (sg.loading ? 'Searching…' : 'No city was found') + '</div>';
        } else {
            var shownRemoteHead = false;
            if (sg.local.length) html += '<div class="sg-head">Bangladesh Districts</div>';
            items.forEach(function (it, i) {
                if (it.t === 'g' && !shownRemoteHead) { html += '<div class="sg-head">Other places</div>'; shownRemoteHead = true; }
                var right = it.t === 'd'
                    ? (it.temp !== null ? '<span class="sg-r">' + esc(it.icon) + ' ' + it.temp + '°</span>' : '<span class="sg-tag">BD</span>')
                    : '<span class="sg-tag">World</span>';
                html += '<div class="sg-item" role="option" data-i="' + i + '"><div><span class="sg-name">' + hl(it.name, sg.q) +
                        '</span><span class="sg-sub">' + esc(it.sub) + '</span></div>' + right + '</div>';
            });
            if (sg.loading) html += '<div class="sg-empty">Searching more…</div>';
        }
        box.innerHTML = html;
        box.hidden = false;
        if (inp) inp.setAttribute('aria-expanded', 'true');
        sg.idx = -1;
    }
    function remoteSearch(q) {
        var seq = ++sg.seq;
        fetch('https://geocoding-api.open-meteo.com/v1/search?name=' + encodeURIComponent(q) + '&count=8&language=en&format=json')
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (seq !== sg.seq) return;
                var localNames = {};
                DIST.all.forEach(function (a) { localNames[a[0].toLowerCase()] = 1; });
                var res = (j.results || []).filter(function (x) {
                    return !(x.country_code === 'BD' && localNames[(x.name || '').toLowerCase()]);
                }).slice(0, 6).map(function (x) {
                    return { t: 'g', name: x.name, sub: [x.admin1, x.country].filter(Boolean).join(', '),
                             lat: x.latitude, lon: x.longitude, full: x.name + (x.country ? ', ' + x.country : '') };
                });
                sg.loading = false;
                renderSg(res);
            })
            .catch(function () { if (seq === sg.seq) { sg.loading = false; renderSg([]); } });
    }
    function onType(inp) {
        var q = inp.value.trim().toLowerCase();
        clearTimeout(sg.timer);
        sg.seq++;
        if (!q) { hideSg(); return; }
        sg.q = q;
        sg.local = localMatches(q);
        sg.loading = q.length >= 2;
        renderSg([]);
        if (q.length >= 2) sg.timer = setTimeout(function () { remoteSearch(q); }, 260);
    }
    function setIdx(n) {
        var box = sgBox();
        if (!box) return;
        var els = box.querySelectorAll('.sg-item');
        Array.prototype.forEach.call(els, function (el, i) { el.classList.toggle('on', i === n); });
        sg.idx = n;
        if (els[n] && els[n].scrollIntoView) els[n].scrollIntoView({ block: 'nearest' });
    }
    function pick(it) {
        if (!it) return;
        hideSg();
        var inp = $('#cityInput');
        if (inp) inp.value = it.name;
        var q;
        if (it.t === 'd') q = new URLSearchParams({ city: it.name, unit: unitNow() });
        else q = new URLSearchParams({ lat: Number(it.lat).toFixed(4), lon: Number(it.lon).toFixed(4), name: it.full, unit: unitNow() });
        go('?' + q.toString(), true);
    }

    document.addEventListener('input', function (e) {
        if (e.target && e.target.id === 'cityInput') onType(e.target);
    });
    document.addEventListener('focusin', function (e) {
        if (e.target && e.target.id === 'cityInput' && e.target.value.trim()) onType(e.target);
    });
    document.addEventListener('mousedown', function (e) {
        var it = e.target.closest ? e.target.closest('.sg-item') : null;
        if (it) { e.preventDefault(); pick(sg.items[parseInt(it.dataset.i, 10)]); return; }
        if (!(e.target.closest && e.target.closest('.search'))) hideSg();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && rp.open) { closeReport(); return; }
        if (!e.target || e.target.id !== 'cityInput') return;
        var box = sgBox(), n = sg.items.length;
        if (e.key === 'Escape') { hideSg(); return; }
        if (!box || box.hidden || !n) return;
        if (e.key === 'ArrowDown') { e.preventDefault(); setIdx((sg.idx + 1) % n); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); setIdx((sg.idx - 1 + n) % n); }
        else if (e.key === 'Enter' && sg.idx >= 0) { e.preventDefault(); pick(sg.items[sg.idx]); }
    });

    /* =========================================================
       9. Live report (64 districts table)
       ========================================================= */
    var rp = { rows: [], sort: 'name', dir: 1, div: 'All', q: '', open: false, timer: 0 };
    rp.cc = 'BD'; rp.country = 'Bangladesh';
    var CODES = 'AD AE AF AG AL AM AO AR AT AU AZ BA BB BD BE BF BG BH BI BJ BN BO BR BS BT BW BY BZ CA CD CF CG CH CI CL CM CN CO CR CU CV CY CZ DE DJ DK DM DO DZ EC EE EG ER ES ET FI FJ FM FR GA GB GD GE GH GM GN GQ GR GT GW GY HK HN HR HT HU ID IE IL IN IQ IR IS IT JM JO JP KE KG KH KI KM KN KP KR KW KZ LA LB LC LI LK LR LS LT LU LV LY MA MC MD ME MG MH MK ML MM MN MR MT MU MV MW MX MY MZ NA NE NG NI NL NO NP NR NZ OM PA PE PG PH PK PL PS PT PW PY QA RO RS RU RW SA SB SC SD SE SG SI SK SL SM SN SO SR SS ST SV SY SZ TD TG TH TJ TL TM TN TO TR TT TV TW TZ UA UG US UY UZ VA VC VE VN VU WS XK YE ZA ZM ZW'.split(' ');
    (function fillCountries() {
        var names = window.Intl && Intl.DisplayNames ? new Intl.DisplayNames(['en'], { type: 'region' }) : null;
        var sel = $('#rpCountry');
        CODES.map(function (c) { return [names ? names.of(c) : c, c]; })
            .sort(function (a, b) { return a[0].localeCompare(b[0]); })
            .forEach(function (x) { sel.add(new Option(x[0], x[1], x[1] === 'BD', x[1] === 'BD')); });
        sel.addEventListener('change', function () {
            rp.cc = sel.value; rp.country = sel.options[sel.selectedIndex].text;
            rp.div = 'All'; rp.q = ''; $('#rpFilter').value = '';
            rp.sort = rp.cc === 'BD' ? 'name' : 'people'; rp.dir = rp.cc === 'BD' ? 1 : -1;
            rp.rows = rp.cc === 'BD' ? (DIST.rows || []).slice() : [];
            showMsg(''); renderReport();
            if (!rp.rows.length) refreshReport();
        });
    })();
    function isBD() { return rp.cc === 'BD'; }
    function placeWord() { return isBD() ? 'districts' : 'cities'; }
    function columns() {
        if (isBD()) return COLS;
        return COLS.map(function (c) { return c[0] === 'name' ? ['name', 'City', 'l'] : c[0] === 'div' ? ['people', 'Population', ''] : c; });
    }
    var COLS = [
        ['name', 'District', 'l'], ['div', 'Division', 'l'], ['cond', 'Condition', 'l'], ['aqi', 'AQI', ''],
        ['temp', 'Temp', ''], ['feels', 'Feels', ''], ['hi', 'High', ''], ['lo', 'Low', ''],
        ['hum', 'Humidity', ''], ['wind', 'Wind', ''], ['rain', 'Rain now', ''], ['pop', 'Rain chance', '']
    ];

    function heat(t) {
        var c = DIST.unit === 'f' ? (t - 32) * 5 / 9 : t;
        var p = Math.min(Math.max((c - 8) / 32, 0), 1);
        var h = Math.round(215 - 215 * p);
        return 'background:hsla(' + h + ',85%,52%,.34);box-shadow:inset 0 0 0 1px hsla(' + h + ',90%,65%,.55)';
    }
    function aqiRgb(v) {
        return v <= 50 ? [94, 224, 138] : v <= 100 ? [244, 226, 90] : v <= 150 ? [255, 176, 74] : v <= 200 ? [255, 107, 107] : v <= 300 ? [199, 125, 255] : [217, 72, 110];
    }
    function aqiPill(v) {
        if (v === null || v === undefined) return '–';
        var c = aqiRgb(v).join(',');
        return '<span class="rp-pill" style="background:rgba(' + c + ',.3);box-shadow:inset 0 0 0 1px rgba(' + c + ',.7)">' + v + '</span>';
    }
    function isRainy(r) {
        return r.rain > 0 || (r.code >= 51 && r.code <= 67) || (r.code >= 80 && r.code <= 82) || r.code >= 95;
    }
    function buildStats(rows) {
        if (!rows.length) return '';
        var sum = 0, hot = rows[0], cold = rows[0], hum = rows[0], wind = rows[0], rainy = 0;
        rows.forEach(function (r) {
            sum += r.temp;
            if (r.temp > hot.temp) hot = r;
            if (r.temp < cold.temp) cold = r;
            if (r.hum > hum.hum) hum = r;
            if (r.wind > wind.wind) wind = r;
            if (isRainy(r)) rainy++;
        });
        var sym = DIST.unit === 'f' ? '°F' : '°C';
        var list = [
            ['Average temp', (sum / rows.length).toFixed(1) + sym, (rp.div === 'All' ? rp.country : rp.div) + ' · ' + rows.length + ' ' + placeWord()],
            ['Hottest', hot.temp + '°', hot.name],
            ['Coolest', cold.temp + '°', cold.name],
            ['Most humid', hum.hum + '%', hum.name],
            ['Windiest', wind.wind + ' ' + DIST.wu, wind.name],
            ['Rain now', rainy + '', 'of ' + rows.length + ' ' + placeWord()]
        ];
        var worst = null;
        rows.forEach(function (r) { if (r.aqi !== null && (!worst || r.aqi > worst.aqi)) worst = r; });
        if (worst) list.push(['Worst air (AQI)', worst.aqi + '', worst.name]);
        return list.map(function (s, i) {
            return '<div class="rp-stat" style="--i:' + i + '"><small>' + esc(s[0]) + '</small><b>' + esc(s[1]) + '</b><span>' + esc(s[2]) + '</span></div>';
        }).join('');
    }
    function renderReport() {
        var all = rp.rows;
        var divs = ['All'];
        all.forEach(function (r) { if (divs.indexOf(r.div) < 0) divs.push(r.div); });

        var base = rp.div === 'All' ? all : all.filter(function (r) { return r.div === rp.div; });
        $('#rpStats').innerHTML = buildStats(base);
        $('#rpTitle').textContent = rp.country + ' · ' + all.length + ' ' + (isBD() ? 'Districts' : 'Cities');
        $('#rpChips').innerHTML = !isBD() ? '' : divs.map(function (d) {
            return '<button type="button" data-div="' + esc(d) + '" class="' + (d === rp.div ? 'on' : '') + '">' + esc(d) + '</button>';
        }).join('');

        var q = rp.q.toLowerCase();
        var rows = base.filter(function (r) { return !q || r.name.toLowerCase().indexOf(q) >= 0; });
        var k = rp.sort, d = rp.dir;
        rows = rows.slice().sort(function (a, b) {
            var x = a[k], y = b[k];
            if (typeof x === 'string') return x.localeCompare(y) * d;
            return (x - y) * d || a.name.localeCompare(b.name);
        });

        $('#rpHead').innerHTML = '<th class="l" style="cursor:default">#</th>' + columns().map(function (c) {
            var on = c[0] === rp.sort;
            return '<th data-k="' + c[0] + '" class="' + c[2] + (on ? ' sorted' : '') + '">' + c[1] +
                   '<span class="ar">' + (on ? (rp.dir > 0 ? '↑' : '↓') : '') + '</span></th>';
        }).join('');

        $('#rpBody').innerHTML = rows.map(function (r, i) {
            return '<tr data-name="' + esc(r.name) + '" style="--i:' + Math.min(i, 22) + '">' +
                '<td class="rk l">' + (i + 1) + '</td>' +
                '<td class="l nm">' + esc(r.name) + '</td>' +
                (isBD() ? '<td class="l dv">' + esc(r.div) + '</td>' : '') +
                (isBD() ? '' : '<td>' + Number(r.people).toLocaleString('en') + '</td>') +
                '<td class="l">' + esc(r.icon) + ' ' + esc(r.cond) + '</td>' +
                '<td>' + aqiPill(r.aqi) + '</td>' +
                '<td><span class="rp-pill" style="' + heat(r.temp) + '">' + r.temp + '°</span></td>' +
                '<td>' + r.feels + '°</td><td>' + r.hi + '°</td><td>' + r.lo + '°</td>' +
                '<td><span class="rp-hum"><i style="--w:' + r.hum + '%"></i>' + r.hum + '%</span></td>' +
                '<td>' + r.wind + ' <small style="opacity:.65">' + esc(r.dir) + '</small></td>' +
                '<td>' + r.rain + ' mm</td><td>' + r.pop + '%</td></tr>';
        }).join('') || '<tr><td colspan="13" class="l" style="padding:22px;color:var(--muted)">No data to show.</td></tr>';

        var obs = (all[0] && all[0].obs) || DIST.updated || '';
        $('#rpUpdated').textContent = obs ? 'Live · data as of ' + obs + (isBD() ? ' (BST)' : ' (local time)') + ' · auto-refresh every 5 min' : 'Live data';
    }
    function showMsg(t) {
        var m = $('#rpMsg');
        if (!m) return;
        m.textContent = t || '';
        m.hidden = !t;
    }
    function openReport() {
        var m = $('#report');
        if (!m) return;
        rp.rows = isBD() ? (DIST.rows || []).slice() : [];
        rp.q = ''; rp.div = 'All';
        var f = $('#rpFilter'); if (f) f.value = '';
        m.classList.remove('closing');
        m.hidden = false;
        body.classList.add('rp-open');
        rp.open = true;
        showMsg('');
        renderReport();
        clearInterval(rp.timer);
        rp.timer = setInterval(refreshReport, 300000);
        if (!rp.rows.length) refreshReport();
        var x = $('#rpClose'); if (x) x.focus();
    }
    function closeReport() {
        var m = $('#report');
        if (!m || !rp.open) return;
        rp.open = false;
        clearInterval(rp.timer);
        m.classList.add('closing');
        setTimeout(function () {
            m.hidden = true;
            m.classList.remove('closing');
            body.classList.remove('rp-open');
        }, 300);
    }
    function refreshReport() {
        var b = $('#rpRefresh');
        if (b) b.classList.add('busy');
        var cc = rp.cc;
        fetch('?report=1&cc=' + cc + '&unit=' + unitNow(), { cache: 'no-store' })
            .then(function (r) { return r.json(); })
            .then(function (j) {
                if (cc !== rp.cc) return;
                if (!j.ok) throw new Error('no data');
                if (cc === 'BD') DIST.rows = j.rows;
                DIST.updated = j.updated; DIST.wu = j.wu;
                rp.rows = j.rows;
                showMsg('');
                renderReport();
            })
            .catch(function () { showMsg('Could not load live data. Check your internet and press Refresh.'); })
            .then(function () { if (b) b.classList.remove('busy'); });
    }
    function downloadPdf() {
        if (!window.jspdf) { showMsg('PDF tool did not load. Check your internet and reload the page.'); return; }
        var sym = DIST.unit === 'f' ? 'F' : 'C';
        var doc = new window.jspdf.jsPDF({ orientation: 'landscape' });
        doc.setFontSize(16);
        doc.text(rp.country + ' Weather and Air Quality Report', 14, 15);
        doc.setFontSize(9);
        doc.text(rp.rows.length + ' ' + placeWord() + ', data as of ' + ((rp.rows[0] && rp.rows[0].obs) || DIST.updated) + (isBD() ? ' (BST), ' : ' (local time), ') + new Date().toLocaleDateString('en-GB'), 14, 21);
        doc.autoTable({
            startY: 26,
            head: [['#', isBD() ? 'District' : 'City', isBD() ? 'Division' : 'Population', 'Condition', 'AQI', 'Temp ' + sym, 'Feels', 'High', 'Low', 'Humidity', 'Wind ' + DIST.wu, 'Rain mm', 'Rain %']],
            body: rp.rows.map(function (r, i) {
                return [i + 1, r.name, isBD() ? r.div : Number(r.people).toLocaleString('en'), r.cond, r.aqi === null ? '-' : r.aqi, r.temp, r.feels, r.hi, r.lo, r.hum + '%', r.wind + ' ' + r.dir, r.rain, r.pop + '%'];
            }),
            styles: { fontSize: 8, cellPadding: 1.8 },
            headStyles: { fillColor: [36, 54, 107] },
            didParseCell: function (d) {
                if (d.section === 'body' && d.column.index === 4 && d.cell.raw !== '-') d.cell.styles.fillColor = aqiRgb(d.cell.raw);
            }
        });
        doc.save(rp.cc.toLowerCase() + '-weather-report-' + new Date().toISOString().slice(0, 10) + '.pdf');
    }

    document.addEventListener('click', function (e) {
        var t = e.target;
        if (!t.closest) return;
        if (t.closest('[data-open-report]')) { openReport(); return; }
        if (t.closest('[data-close]')) { closeReport(); return; }
        if (t.closest('#rpRefresh')) { refreshReport(); return; }
        if (t.closest('#rpPdf')) { downloadPdf(); return; }
        var chip = t.closest('#rpChips button');
        if (chip) { rp.div = chip.dataset.div; renderReport(); return; }
        var th = t.closest('#rpHead th[data-k]');
        if (th) {
            var k = th.dataset.k;
            if (rp.sort === k) rp.dir = -rp.dir; else { rp.sort = k; rp.dir = (k === 'name' || k === 'div' || k === 'cond') ? 1 : -1; }
            renderReport();
            return;
        }
        var tr = t.closest('#rpBody tr[data-name]');
        if (tr) {
            var name = tr.dataset.name;
            closeReport();
            setTimeout(function () { var row = rp.rows.filter(function (r) { return r.name === name; })[0];
                var q = isBD() ? { city: name, unit: unitNow() } : { lat: row.lat, lon: row.lon, name: name + ', ' + rp.country, unit: unitNow() };
                go('?' + new URLSearchParams(q).toString(), true); }, 320);
        }
    });
    document.addEventListener('input', function (e) {
        if (e.target && e.target.id === 'rpFilter') { rp.q = e.target.value.trim(); renderReport(); }
    });

    /* =========================================================
       Init (first load + after every page change)
       ========================================================= */
    function init() {
        var a = app();
        if (!a) return;
        loadDist();
        clearTimeout(sg.timer); hideSg();
        runCounts(a);
        var list = $('.cities'), on = $('.cities a.on');
        if (list && on) { list.style.scrollBehavior = 'auto'; list.scrollTop = Math.max(0, on.offsetTop - 70); list.style.scrollBehavior = ''; }
        startClock();
        scheduleBolts();
        initCloud();
        setMode(body.dataset.theme, parseInt(a.dataset.rain || '2', 10));
    }

    resizeFx();
    init();
})();

</script>
</body>
</html>