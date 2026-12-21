<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

function json_response(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function is_google_host(string $host): bool
{
    return $host === 'maps.app.goo.gl' ||
        $host === 'goo.gl' ||
        preg_match('/^(?:[a-z0-9-]+\.)*google\.(?:com|[a-z]{2,3}\.[a-z]{2}|[a-z]{2})$/i', $host) === 1;
}

function validated_https_url(string $url): ?array
{
    $parts = parse_url($url);
    if (
        !is_array($parts) ||
        strtolower((string) ($parts['scheme'] ?? '')) !== 'https' ||
        empty($parts['host']) ||
        isset($parts['user']) ||
        isset($parts['pass']) ||
        (isset($parts['port']) && (int) $parts['port'] !== 443) ||
        !is_google_host(strtolower($parts['host']))
    ) {
        return null;
    }

    return $parts;
}

function resolve_location(string $currentUrl, string $location): string
{
    if (preg_match('/^https:\/\//i', $location) === 1) {
        return $location;
    }
    if (substr($location, 0, 2) === '//') {
        return 'https:' . $location;
    }

    $parts = parse_url($currentUrl);
    $origin = 'https://' . $parts['host'];
    if (isset($parts['port']) && (int) $parts['port'] !== 443) {
        $origin .= ':' . (int) $parts['port'];
    }
    if (substr($location, 0, 1) === '/') {
        return $origin . $location;
    }
    if (substr($location, 0, 1) === '?') {
        return $origin . ($parts['path'] ?? '/') . $location;
    }

    $path = $parts['path'] ?? '/';
    $directory = substr($path, 0, strrpos($path, '/') + 1);
    return $origin . $directory . $location;
}

function coordinates_from_url(string $url): ?array
{
    $decodedUrl = rawurldecode($url);
    $sources = [];

    if (preg_match('/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/i', $decodedUrl, $match) === 1) {
        $sources[] = $match[1] . ',' . $match[2];
    }

    $query = (string) (parse_url($url, PHP_URL_QUERY) ?? '');
    parse_str($query, $parameters);
    foreach (['query', 'q', 'destination', 'll', 'center'] as $key) {
        if (isset($parameters[$key]) && is_string($parameters[$key])) {
            $sources[] = $parameters[$key];
        }
    }

    if (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $decodedUrl, $match) === 1) {
        $sources[] = $match[1] . ',' . $match[2];
    }

    foreach ($sources as $source) {
        if (preg_match('/(-?\d{1,2}(?:\.\d+)?)\s*,\s*(-?\d{1,3}(?:\.\d+)?)/', $source, $match) !== 1) {
            continue;
        }
        $latitude = (float) $match[1];
        $longitude = (float) $match[2];
        if ($latitude >= -90 && $latitude <= 90 && $longitude >= -180 && $longitude <= 180) {
            return ['latitude' => $latitude, 'longitude' => $longitude];
        }
    }

    return null;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(405, ['success' => false, 'message' => 'Metode tidak diperbolehkan.']);
}
if (!function_exists('curl_init')) {
    json_response(503, ['success' => false, 'message' => 'PHP cURL belum aktif. Aktifkan ekstensi cURL di XAMPP.']);
}

$shortUrl = trim((string) ($_POST['url'] ?? ''));
if (strlen($shortUrl) > 2048 || filter_var($shortUrl, FILTER_VALIDATE_URL) === false) {
    json_response(422, ['success' => false, 'message' => 'Tautan Google Maps tidak valid.']);
}

$initialParts = validated_https_url($shortUrl);
if (
    $initialParts === null ||
    !in_array(strtolower($initialParts['host']), ['maps.app.goo.gl', 'goo.gl'], true)
) {
    json_response(422, ['success' => false, 'message' => 'Hanya tautan pendek resmi Google Maps yang dapat diurai di server.']);
}

$currentUrl = $shortUrl;
for ($redirectCount = 0; $redirectCount <= 5; $redirectCount++) {
    $parts = validated_https_url($currentUrl);
    if ($parts === null) {
        json_response(422, ['success' => false, 'message' => 'Arah tautan bukan domain Google yang diizinkan.']);
    }

    $redirectLocation = '';
    $curl = curl_init($currentUrl);
    curl_setopt_array($curl, [
        CURLOPT_NOBODY => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_USERAGENT => 'KopiPark Google Maps coordinate resolver',
        CURLOPT_HEADERFUNCTION => static function ($handle, string $header) use (&$redirectLocation): int {
            if (stripos($header, 'Location:') === 0) {
                $redirectLocation = trim(substr($header, strlen('Location:')));
            }
            return strlen($header);
        }
    ]);

    $response = curl_exec($curl);
    $curlError = curl_error($curl);
    $httpStatus = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    if ($response === false) {
        json_response(502, ['success' => false, 'message' => 'Google Maps tidak dapat dihubungi: ' . $curlError]);
    }

    if (in_array($httpStatus, [301, 302, 303, 307, 308], true)) {
        if ($redirectLocation === '') {
            json_response(502, ['success' => false, 'message' => 'Google Maps tidak mengirim alamat tujuan tautan.']);
        }
        $currentUrl = resolve_location($currentUrl, $redirectLocation);
        continue;
    }

    if ($httpStatus < 200 || $httpStatus >= 300) {
        json_response(502, ['success' => false, 'message' => 'Google Maps mengembalikan respons HTTP ' . $httpStatus . '.']);
    }

    $coordinates = coordinates_from_url($currentUrl);
    if ($coordinates === null) {
        json_response(422, ['success' => false, 'message' => 'Koordinat tidak ditemukan pada tautan Maps.']);
    }

    json_response(200, ['success' => true] + $coordinates);
}

json_response(502, ['success' => false, 'message' => 'Tautan Google Maps memiliki terlalu banyak pengalihan.']);
