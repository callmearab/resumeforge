<?php
// save.php — Receives full resume JSON, upserts all tables
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, null, 'Method not allowed');
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) jsonResponse(false, null, 'Invalid JSON');

$db = getDB();

try {
    $db->beginTransaction();

    $resumeId = intval($data['resume_id'] ?? 0);

    // ── Upsert resume master row ────────────────────────────
    $p = $data['personal'] ?? [];
    $dobVal = !empty($p['dob']) ? $p['dob'] : null;

    if ($resumeId > 0) {
        $st = $db->prepare("UPDATE resumes SET
            title=:title, template=:template, full_name=:full_name,
            job_title=:job_title, email=:email, phone=:phone,
            location=:location, website=:website, linkedin=:linkedin,
            github=:github, dob=:dob, summary=:summary
            WHERE id=:id");
        $st->execute([
            'title'     => $p['resume_title'] ?? 'My Resume',
            'template'  => $data['template']  ?? 'modern',
            'full_name' => $p['full_name']    ?? '',
            'job_title' => $p['job_title']    ?? '',
            'email'     => $p['email']        ?? '',
            'phone'     => $p['phone']        ?? '',
            'location'  => $p['location']     ?? '',
            'website'   => $p['website']      ?? '',
            'linkedin'  => $p['linkedin']     ?? '',
            'github'    => $p['github']       ?? '',
            'dob'       => $dobVal,
            'summary'   => $p['summary']      ?? '',
            'id'        => $resumeId,
        ]);
    } else {
        $st = $db->prepare("INSERT INTO resumes
            (title,template,full_name,job_title,email,phone,location,website,linkedin,github,dob,summary)
            VALUES(:title,:template,:full_name,:job_title,:email,:phone,:location,:website,:linkedin,:github,:dob,:summary)");
        $st->execute([
            'title'     => $p['resume_title'] ?? 'My Resume',
            'template'  => $data['template']  ?? 'modern',
            'full_name' => $p['full_name']    ?? '',
            'job_title' => $p['job_title']    ?? '',
            'email'     => $p['email']        ?? '',
            'phone'     => $p['phone']        ?? '',
            'location'  => $p['location']     ?? '',
            'website'   => $p['website']      ?? '',
            'linkedin'  => $p['linkedin']     ?? '',
            'github'    => $p['github']       ?? '',
            'dob'       => $dobVal,
            'summary'   => $p['summary']      ?? '',
        ]);
        $resumeId = (int) $db->lastInsertId();
    }

    // ── Helper: delete + re-insert child rows ───────────────
    $sections = [
        'education'      => ['institution','degree','field','start_date','end_date','gpa','achievements','sort_order'],
        'experience'     => ['job_title','company','location','start_date','end_date','is_current','description','sort_order'],
        'skills'         => ['category','skill_list','sort_order'],
        'projects'       => ['title','tech_stack','url','start_date','end_date','description','sort_order'],
        'certifications' => ['cert_name','issuer','issue_date','expiry_date','credential_id','sort_order'],
        'languages'      => ['language','proficiency','sort_order'],
        'publications'   => ['pub_title','authors','pub_date','publisher','url','sort_order'],
        'awards'         => ['award_title','issuer','award_date','description','sort_order'],
        'volunteering'   => ['role','organisation','location','start_date','end_date','is_current','description','sort_order'],
    ];

    foreach ($sections as $table => $cols) {
        $db->prepare("DELETE FROM {$table} WHERE resume_id=?")->execute([$resumeId]);

        if (empty($data[$table]) || !is_array($data[$table])) continue;

        $placeholders = implode(',', array_map(fn($c) => ":$c", $cols));
        $colList      = 'resume_id,' . implode(',', $cols);
        $ins = $db->prepare(
            "INSERT INTO {$table} ({$colList}) VALUES(:resume_id,{$placeholders})"
        );

        foreach ($data[$table] as $idx => $row) {
            $row['resume_id']  = $resumeId;
            $row['sort_order'] = $idx;
            // ensure all columns exist
            foreach ($cols as $c) {
                if (!isset($row[$c])) $row[$c] = '';
            }
            $ins->execute($row);
        }
    }

    $db->commit();
    jsonResponse(true, ['resume_id' => $resumeId], 'Saved successfully');

} catch (Exception $e) {
    $db->rollBack();
    jsonResponse(false, null, $e->getMessage());
}
