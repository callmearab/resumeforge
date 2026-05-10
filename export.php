<?php
require_once 'config.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$db   = getDB();
$stmt = $db->prepare("SELECT * FROM resumes WHERE id=?");
$stmt->execute([$id]);
$resume = $stmt->fetch();
if (!$resume) { header('Location: index.php'); exit; }

$sections = [];
foreach (['education','experience','skills','projects','certifications',
          'languages','publications','awards','volunteering'] as $tbl) {
    $st = $db->prepare("SELECT * FROM {$tbl} WHERE resume_id=? ORDER BY sort_order ASC");
    $st->execute([$id]);
    $sections[$tbl] = $st->fetchAll();
}

$template = $resume['template'] ?? 'modern';
$themes   = [
  'modern'  => ['bg'=>'#080f1e','sb'=>'#0d1a2f','head'=>'#0d9488','accent'=>'#c9a84c','text'=>'#e2e8f0','sub'=>'#94a3b8','rule'=>'rgba(255,255,255,0.1)','chip'=>'rgba(255,255,255,0.07)','dark'=>true],
  'classic' => ['bg'=>'#fffdf7','sb'=>'#f5f0e8','head'=>'#1B3A5C','accent'=>'#8B6914','text'=>'#1a1a1a','sub'=>'#555','rule'=>'#ddd','chip'=>'rgba(0,0,0,0.06)','dark'=>false],
  'minimal' => ['bg'=>'#ffffff','sb'=>'#f8fafc','head'=>'#0f172a','accent'=>'#0d9488','text'=>'#0f172a','sub'=>'#64748b','rule'=>'#e2e8f0','chip'=>'rgba(0,0,0,0.04)','dark'=>false],
  'dark'    => ['bg'=>'#0a0a0a','sb'=>'#111','head'=>'#ffffff','accent'=>'#c9a84c','text'=>'#e5e5e5','sub'=>'#888','rule'=>'rgba(255,255,255,0.08)','chip'=>'rgba(255,255,255,0.05)','dark'=>true],
  'accent'  => ['bg'=>'#fafafa','sb'=>'#0A2342','head'=>'#0A2342','accent'=>'#c9a84c','text'=>'#1a1a1a','sub'=>'#555','rule'=>'#dde','chip'=>'rgba(10,35,66,0.06)','dark'=>false],
];
$T = $themes[$template] ?? $themes['modern'];

$profMap = [
  'Native'=>100,'C2 — Mastery'=>95,'C1 — Advanced'=>80,
  'B2 — Upper Intermediate'=>65,'B1 — Intermediate'=>50,
  'A2 — Elementary'=>30,'A1 — Beginner'=>15
];

$e  = fn($v) => htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');

function secTitle(string $label, array $T): string {
    return '<div style="font-family:Syne,sans-serif;font-size:7.5pt;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:'.$T['accent'].';margin:18px 0 8px;display:flex;align-items:center;gap:6px">'.$label.'<span style="flex:1;height:1px;background:'.$T['rule'].';display:inline-block"></span></div>';
}
function sbTitle(string $label, array $T): string {
    $c = $T['dark'] ? $T['accent'] : $T['head'];
    return '<div style="font-family:Syne,sans-serif;font-size:7pt;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:'.$c.';margin:16px 0 8px;padding-bottom:5px;border-bottom:1px solid '.$T['rule'].'">'.$label.'</div>';
}
function bullets(string $text, array $T): string {
    $lines = array_filter(array_map('trim', preg_split('/[\n•◆]+/', $text)));
    $html  = '<ul style="list-style:none;padding:0;margin:4px 0 0">';
    foreach ($lines as $line) {
        $html .= '<li style="display:flex;gap:6px;margin-bottom:3px;font-size:8.8pt;line-height:1.5;color:'.$T['text'].'"><span style="color:'.$T['accent'].';font-size:6pt;flex-shrink:0;margin-top:4px">◆</span><span>'.htmlspecialchars($line, ENT_QUOTES, 'UTF-8').'</span></li>';
    }
    return $html . '</ul>';
}

$filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $resume['full_name'] ?? 'Resume') . '_Resume.html';
header('Content-Type: text/html; charset=UTF-8');
header('Content-Disposition: attachment; filename="'.$filename.'"');
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $e($resume['full_name']) ?> — Resume</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{background:#111;font-family:'DM Sans',sans-serif}
.page{width:850px;min-height:1100px;margin:30px auto;background:<?= $T['bg'] ?>;display:grid;grid-template-columns:230px 1fr;box-shadow:0 40px 120px rgba(0,0,0,.6);font-size:9.5pt;color:<?= $T['text'] ?>}
.sb{background:<?= $T['sb'] ?>;padding:36px 20px;border-right:1px solid <?= $T['rule'] ?>}
.mn{padding:36px 28px;background:<?= $T['bg'] ?>}
.nb{border-bottom:2.5px solid <?= $T['accent'] ?>;padding-bottom:16px;margin-bottom:18px}
.nb h1{font-family:Syne,sans-serif;font-size:24pt;font-weight:800;color:<?= $T['head'] ?>;line-height:1.1;margin-bottom:4px}
.nb .tl{font-size:9.5pt;color:<?= $T['accent'] ?>;font-weight:500}
.ci{display:flex;gap:8px;margin-bottom:6px;align-items:flex-start}
.ck{color:<?= $T['accent'] ?>;font-size:9pt;flex-shrink:0;margin-top:1px}
.cv{font-size:8pt;color:<?= $T['sub'] ?>;word-break:break-all;line-height:1.4}
.chip{display:inline-block;background:<?= $T['chip'] ?>;border:1px solid <?= $T['rule'] ?>;border-radius:4px;padding:2px 7px;font-size:7.5pt;color:<?= $T['sub'] ?>;margin:2px 2px 2px 0;line-height:1.6}
.lt{height:3px;background:<?= $T['dark']?'rgba(255,255,255,.1)':'#e2e8f0' ?>;border-radius:3px;margin-top:3px;overflow:hidden}
.lf{height:100%;background:linear-gradient(90deg,<?= $T['accent'] ?>,<?= $T['head'] ?>);border-radius:3px}
.en{margin-bottom:14px}
.eh{display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:2px}
.et{font-weight:700;font-size:9.5pt;color:<?= $T['head'] ?>;font-family:Syne,sans-serif}
.eo{font-weight:600;font-size:8.5pt;color:<?= $T['dark']?$T['head']:$T['accent'] ?>}
.ed{font-size:7.8pt;color:<?= $T['sub'] ?>;white-space:nowrap;font-style:italic;flex-shrink:0;font-family:'DM Mono',monospace}
.el{font-size:7.8pt;color:<?= $T['sub'] ?>;margin-bottom:3px}
.edesc{font-size:8.8pt;color:<?= $T['text'] ?>;line-height:1.55;white-space:pre-wrap}
.cr{display:flex;justify-content:space-between;align-items:flex-start;gap:8px;padding:5px 0;border-bottom:1px solid <?= $T['rule'] ?>;font-size:8.5pt}
.cr:last-child{border-bottom:none}
.fn{margin-top:28px;padding-top:12px;border-top:1px solid <?= $T['rule'] ?>;font-size:7.5pt;color:<?= $T['sub'] ?>;text-align:center;font-style:italic}
@media print{html,body{background:#fff!important}.page{box-shadow:none;margin:0;width:100%}}
@page{margin:0;size:A4}
</style>
</head>
<body>
<div class="page">

<!-- SIDEBAR -->
<div class="sb">
  <?= sbTitle('Contact', $T) ?>
  <?php if ($resume['email']): ?><div class="ci"><span class="ck">✉</span><span class="cv"><?= $e($resume['email']) ?></span></div><?php endif; ?>
  <?php if ($resume['phone']): ?><div class="ci"><span class="ck">☎</span><span class="cv"><?= $e($resume['phone']) ?></span></div><?php endif; ?>
  <?php if ($resume['location']): ?><div class="ci"><span class="ck">⌂</span><span class="cv"><?= $e($resume['location']) ?></span></div><?php endif; ?>
  <?php if ($resume['linkedin']): ?><div class="ci"><span class="ck">in</span><span class="cv"><?= $e(preg_replace('#https?://(www\.)?linkedin\.com/in/?#','', $resume['linkedin'])) ?></span></div><?php endif; ?>
  <?php if ($resume['github']): ?><div class="ci"><span class="ck">⌥</span><span class="cv"><?= $e(preg_replace('#https?://(www\.)?github\.com/?#','', $resume['github'])) ?></span></div><?php endif; ?>
  <?php if ($resume['website']): ?><div class="ci"><span class="ck">🌐</span><span class="cv"><?= $e($resume['website']) ?></span></div><?php endif; ?>
  <?php if ($resume['dob']): ?><div class="ci"><span class="ck">◈</span><span class="cv"><?= date('d M Y', strtotime($resume['dob'])) ?></span></div><?php endif; ?>

  <?php if ($sections['skills']): ?>
    <?= sbTitle('Skills', $T) ?>
    <?php foreach ($sections['skills'] as $sg): ?>
    <div style="margin-bottom:10px">
      <div style="font-size:7.5pt;font-weight:600;color:<?= $T['sub'] ?>;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px"><?= $e($sg['category']) ?></div>
      <?php foreach (array_filter(array_map('trim', explode(',', $sg['skill_list'] ?? ''))) as $sk): ?><span class="chip"><?= $e($sk) ?></span><?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($sections['languages']): ?>
    <?= sbTitle('Languages', $T) ?>
    <?php foreach ($sections['languages'] as $l): $pct = $profMap[$l['proficiency']] ?? 50; ?>
    <div style="margin-bottom:9px">
      <div style="display:flex;justify-content:space-between;font-size:8pt">
        <span style="color:<?= $T['text'] ?>;font-weight:600"><?= $e($l['language']) ?></span>
        <span style="color:<?= $T['sub'] ?>"><?= $e(explode(' — ', $l['proficiency'])[0]) ?></span>
      </div>
      <div class="lt"><div class="lf" style="width:<?= $pct ?>%"></div></div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($sections['awards']): ?>
    <?= sbTitle('Honours', $T) ?>
    <?php foreach ($sections['awards'] as $aw): ?>
    <div style="margin-bottom:9px">
      <div style="font-size:8pt;font-weight:600;color:<?= $T['text'] ?>">🏆 <?= $e($aw['award_title']) ?></div>
      <?php if ($aw['issuer']): ?><div style="font-size:7.5pt;color:<?= $T['sub'] ?>"><?= $e($aw['issuer']) ?></div><?php endif; ?>
      <?php if ($aw['award_date']): ?><div style="font-size:7pt;color:<?= $T['sub'] ?>;font-style:italic"><?= $e($aw['award_date']) ?></div><?php endif; ?>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- MAIN -->
<div class="mn">
  <div class="nb">
    <h1><?= $e($resume['full_name']) ?></h1>
    <?php if ($resume['job_title']): ?><div class="tl"><?= $e($resume['job_title']) ?></div><?php endif; ?>
  </div>

  <?php if ($resume['summary']): ?>
    <?= secTitle('Profile', $T) ?>
    <p style="font-size:8.8pt;line-height:1.6;color:<?= $T['text'] ?>"><?= nl2br($e($resume['summary'])) ?></p>
  <?php endif; ?>

  <?php if ($sections['education']): ?>
    <?= secTitle('Education', $T) ?>
    <?php foreach ($sections['education'] as $ed): ?>
    <div class="en">
      <div class="eh">
        <div>
          <div class="et"><?= $e($ed['degree'] ?: $ed['institution']) ?><?= $ed['field'] ? ' — '.$e($ed['field']) : '' ?></div>
          <div class="eo"><?= $e($ed['institution']) ?></div>
        </div>
        <div class="ed"><?= $e(trim(($ed['start_date']??'').($ed['end_date']?' – '.$ed['end_date']:''))) ?></div>
      </div>
      <?php if ($ed['gpa']): ?><div class="el">GPA: <?= $e($ed['gpa']) ?></div><?php endif; ?>
      <?php if ($ed['achievements']): ?><div class="edesc"><?= $e($ed['achievements']) ?></div><?php endif; ?>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($sections['experience']): ?>
    <?= secTitle('Professional Experience', $T) ?>
    <?php foreach ($sections['experience'] as $ex): ?>
    <div class="en">
      <div class="eh">
        <div>
          <div class="et"><?= $e($ex['job_title']) ?></div>
          <div class="eo"><?= $e($ex['company']) ?><?= $ex['location'] ? ' · '.$e($ex['location']) : '' ?></div>
        </div>
        <div class="ed"><?= $e($ex['start_date']??'') ?><?= $ex['is_current'] ? ' – Present' : ($ex['end_date'] ? ' – '.$e($ex['end_date']) : '') ?></div>
      </div>
      <?php if ($ex['description']): echo bullets($ex['description'], $T); endif; ?>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($sections['projects']): ?>
    <?= secTitle('Projects', $T) ?>
    <?php foreach ($sections['projects'] as $p): ?>
    <div class="en">
      <div class="eh">
        <div>
          <div class="et"><?= $e($p['title']) ?></div>
          <?php if ($p['tech_stack']): ?><div class="eo" style="font-size:7.8pt"><?= $e($p['tech_stack']) ?></div><?php endif; ?>
          <?php if ($p['url']): ?><div style="font-size:7.5pt;color:<?= $T['accent'] ?>"><?= $e($p['url']) ?></div><?php endif; ?>
        </div>
        <div class="ed"><?= $e(trim(($p['start_date']??'').($p['end_date']?' – '.$p['end_date']:''))) ?></div>
      </div>
      <?php if ($p['description']): ?><div class="edesc"><?= $e($p['description']) ?></div><?php endif; ?>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($sections['certifications']): ?>
    <?= secTitle('Certifications & Courses', $T) ?>
    <?php foreach ($sections['certifications'] as $c): ?>
    <div class="cr">
      <div>
        <div style="font-weight:600;color:<?= $T['text'] ?>"><?= $e($c['cert_name']) ?></div>
        <?php if ($c['issuer']): ?><div style="font-size:7.8pt;color:<?= $T['sub'] ?>"><?= $e($c['issuer']) ?></div><?php endif; ?>
      </div>
      <div style="font-size:7.8pt;color:<?= $T['sub'] ?>;font-style:italic;white-space:nowrap"><?= $e($c['issue_date']??'') ?></div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($sections['publications']): ?>
    <?= secTitle('Publications', $T) ?>
    <?php foreach ($sections['publications'] as $pub): ?>
    <div class="en" style="font-size:8.8pt;line-height:1.55">
      <b style="color:<?= $T['head'] ?>"><?= $e($pub['authors'] ?: $resume['full_name']) ?></b>
      <?= $pub['pub_date'] ? ' ('.$e($pub['pub_date']).').' : '' ?>
      <em><?= $e($pub['pub_title']) ?>.</em>
      <?= $pub['publisher'] ? '<span style="color:'.$T['sub'].'">'.$e($pub['publisher']).'.</span>' : '' ?>
      <?= $pub['url'] ? '<span style="color:'.$T['accent'].'">'.$e($pub['url']).'</span>' : '' ?>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($sections['volunteering']): ?>
    <?= secTitle('Leadership & Volunteering', $T) ?>
    <?php foreach ($sections['volunteering'] as $v): ?>
    <div class="en">
      <div class="eh">
        <div>
          <div class="et"><?= $e($v['role']) ?></div>
          <div class="eo"><?= $e($v['organisation']??'') ?><?= !empty($v['location']) ? ' · '.$e($v['location']) : '' ?></div>
        </div>
        <div class="ed"><?= $e($v['start_date']??'') ?><?= $v['is_current'] ? ' – Present' : (!empty($v['end_date']) ? ' – '.$e($v['end_date']) : '') ?></div>
      </div>
      <?php if ($v['description']): echo bullets($v['description'], $T); endif; ?>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <div class="fn">References, writing samples &amp; transcripts available upon request</div>
</div>
</div>
</body>
</html>
<?php
echo ob_get_clean();
