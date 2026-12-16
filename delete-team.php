<?php

require __DIR__ . '/src/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my-teams.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    header('Location: my-teams.php');
    exit;
}

$db = getDb();

$db->beginTransaction();

try {
    $stmt = $db->prepare(
        'DELETE FROM team_member WHERE team_id = ?'
    );
    $stmt->execute([$id]);

    $stmt = $db->prepare(
        'DELETE FROM team WHERE id = ?'
    );
    $stmt->execute([$id]);

    $db->commit();

} catch (PDOException $e) {
    $db->rollBack();
    throw $e;
}

header('Location: my-teams.php?deleted=1');
exit;