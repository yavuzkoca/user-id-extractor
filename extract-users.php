<?php

$url = 'https://bfmeladder.com/ladders?arena=2bd291d4-a624-481d-af9b-3a63ea9effa7';

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
]);
$html = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err || $html === false) {
    die('Request failed: ' . ($err ?: 'empty response'));
}

libxml_use_internal_errors(true);
$dom = new DOMDocument();
$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
libxml_clear_errors();

$xpath = new DOMXPath($dom);
$rows = $xpath->query("//div[.//img[contains(@class,'miniProfilePicture')] and .//span[contains(@class,'ladderUsername')]]");

$users = [];
$seenIds = [];

foreach ($rows as $row) {
    $img = $xpath->query(".//img[contains(@class,'miniProfilePicture')]", $row)->item(0);
    $span = $xpath->query(".//span[contains(@class,'ladderUsername')]", $row)->item(0);
    if (!$img || !$span) {
        continue;
    }
    $src = $img->getAttribute('src');
    if (!preg_match('/[?&]id=([a-f0-9\-]+)/', $src, $m)) {
        continue;
    }
    $userId = $m[1];
    if (isset($seenIds[$userId])) {
        continue;
    }
    $seenIds[$userId] = true;
    $username = trim($span->textContent);
    $users[] = [
        'username' => $username,
        'userId'   => $userId,
    ];
}

$jsonPath = __DIR__ . '/users.json';
file_put_contents($jsonPath, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo count($users) . " users written to users.json\n";
