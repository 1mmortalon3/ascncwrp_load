<?php
// Server-side only. Set STEAM_WEB_API_KEY in your hosting environment.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
function respond($status, $data) { http_response_code($status); echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { header('Allow: GET'); respond(405, ['error'=>'method_not_allowed']); }
$id = $_GET['steamid'] ?? '';
if (!is_string($id) || !preg_match('/^[0-9]{17}$/D', $id) || strcmp($id, '76561197960265728') < 0 || strcmp($id, '76561202255233023') > 0) respond(400, ['error'=>'invalid_player']);
$key = getenv('STEAM_WEB_API_KEY');
if (!$key) respond(503, ['error'=>'profile_service_not_configured']);
$url = 'https://api.steampowered.com/ISteamUser/GetPlayerSummaries/v2/?' . http_build_query(['key'=>$key,'steamids'=>$id]);
if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_CONNECTTIMEOUT=>3, CURLOPT_TIMEOUT=>6, CURLOPT_FOLLOWLOCATION=>false]);
    $body = curl_exec($ch); $status = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    if ($status !== 200) respond(502, ['error'=>'profile_unavailable']);
} else {
    $body = @file_get_contents($url, false, stream_context_create(['http'=>['timeout'=>6,'follow_location'=>0]]));
}
if (!$body) respond(502, ['error'=>'profile_unavailable']);
$data = json_decode($body, true);
$player = $data['response']['players'][0] ?? null;
if (!is_array($player) || ($player['steamid'] ?? '') !== $id || !is_string($player['personaname'] ?? null)) respond(404, ['error'=>'profile_unavailable']);
respond(200, ['name'=>$player['personaname'], 'avatar'=>$player['avatarfull'] ?? $player['avatarmedium'] ?? '']);
