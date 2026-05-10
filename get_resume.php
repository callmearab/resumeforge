<?php
// get_resume.php — Returns full resume as JSON
require_once 'config.php';
header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);
if (!$id) jsonResponse(false, null, 'Missing ID');

$db = getDB();

try {
    $resume = $db->prepare("SELECT * FROM resumes WHERE id=?");
    $resume->execute([$id]);
    $r = $resume->fetch();
    if (!$r) jsonResponse(false, null, 'Not found');

    $fetch = fn(string $table) =>
        $db->prepare("SELECT * FROM {$table} WHERE resume_id=? ORDER BY sort_order ASC")
           ->execute([$id]) ? [] : [];

    // Proper fetch for each section
    $sections = ['education','experience','skills','projects',
                 'certifications','languages','publications','awards','volunteering'];

    $out = ['resume' => $r];
    foreach ($sections as $t) {
        $st = $db->prepare("SELECT * FROM {$t} WHERE resume_id=? ORDER BY sort_order ASC");
        $st->execute([$id]);
        $out[$t] = $st->fetchAll();
    }

    jsonResponse(true, $out);
} catch (Exception $e) {
    jsonResponse(false, null, $e->getMessage());
}
