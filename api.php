<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    $db = new PDO('sqlite:sports.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $rows = $db->query('SELECT * FROM matches ORDER BY match_date DESC')->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'count'  => count($rows),
        'data'   => $rows,
    ]);
    exit;
}

if ($method === 'POST') {
    $payload = json_decode(file_get_contents('php://input'), true);

    if (!is_array($payload)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid JSON payload']);
        exit;
    }

    foreach (['sport', 'team_home', 'team_away', 'match_date'] as $field) {
        if (empty($payload[$field])) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => "Missing required field: $field"]);
            exit;
        }
    }

    $stmt = $db->prepare(
        'INSERT INTO matches (sport, team_home, team_away, score_home, score_away, match_date, notes)
         VALUES (:sport, :team_home, :team_away, :score_home, :score_away, :match_date, :notes)'
    );

    $stmt->execute([
        ':sport'      => $payload['sport'],
        ':team_home'  => $payload['team_home'],
        ':team_away'  => $payload['team_away'],
        ':score_home' => $payload['score_home'] ?? null,
        ':score_away' => $payload['score_away'] ?? null,
        ':match_date' => $payload['match_date'],
        ':notes'      => $payload['notes'] ?? null,
    ]);

    http_response_code(201);
    echo json_encode([
        'status' => 'success',
        'id'     => (int) $db->lastInsertId(),
    ]);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
