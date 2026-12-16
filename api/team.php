
<?php

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/team.php';

// TODO 1
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    sendJson(['team' => getTeam()]);
}

// TODO 2
$action = $_POST['action'] ?? '';
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id === false || $id === null) {
    sendJson(['message' => 'Identifiant invalide.'], 400);
}

if ($action === 'add') {
    $result = addToTeam(getDb(), $id);

    sendJson([
        'ok' => $result['ok'],
        'team' => getTeam(),
        'message' => $result['message']
    ], $result['ok'] ? 200 : 400);
}

if ($action === 'remove') {
    removeFromTeam($id);
    sendJson(['team' => getTeam()]);
}

sendJson(['message' => 'Action inconnue : utilisez add ou remove.'], 400);

