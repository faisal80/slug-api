<?php
// Set response type to JSON
header("Content-Type: application/json");

// Allow only GET method
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit;
}

// Get the text parameter
$text = $_GET['text'] ?? null;

if (!$text) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing "text" parameter']);
    exit;
}

// Slugify the text
$slug = strtolower(trim($text));
$slug = preg_replace('/[^a-z0-9]+/i', '-', $slug); // Replace non-alphanumerics with dashes
$slug = trim($slug, '-');

// Return JSON response
echo json_encode([
    'original' => $text,
    'slug' => $slug
]);
