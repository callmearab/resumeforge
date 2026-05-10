<?php
require_once 'config.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) jsonResponse(false, null, 'Missing ID');
try {
    getDB()->prepare("DELETE FROM resumes WHERE id=?")->execute([$id]);
    jsonResponse(true, null, 'Deleted');
} catch (Exception $e) {
    jsonResponse(false, null, $e->getMessage());
}
