<?php
require_once 'config.php';
$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$db = getDB();
$r  = $db->prepare("SELECT * FROM resumes WHERE id=?");
$r->execute([$id]);
$resume = $r->fetch();
if (!$resume) { header('Location: index.php'); exit; }

// Fetch all sections
$fetch = function(string $table) use ($db, $id): array {
    $st = $db->prepare("SELECT * FROM {$table} WHERE resume_id=? ORDER BY sort_order ASC");
    $st->execute([$id]);
    return $st->fetchAll();
};

$education      = $fetch('education');
$experience     = $fetch('experience');
$skills         = $fetch('skills');
$projects       = $fetch('projects');
$certifications = $fetch('certifications');
$languages      = $fetch('languages');
$publications   = $fetch('publications');
$awards         = $fetch('awards');
$volunteering   = $fetch('volunteering');
$template       = $resume['template'] ?? 'modern';

// Template color configs
$themes = [
  'modern'  => ['bg'=>'#080f1e','sidebar'=>'#0d1a2f','head'=>'#0d9488','accent'=>'#c9a84c','text'=>'#e2e8f0','sub'=>'#94a3b8','card'=>'rgba(255,255,255,0.04)','rule'=>'rgba(255,255,255,0.1)'],
  'classic' => ['bg'=>'#fffdf7','sidebar'=>'#f5f0e8','head'=>'#1B3A5C','accent'=>'#8B6914','text'=>'#1a1a1a','sub'=>'#555555','card'=>'rgba(0,0,0,0.03)','rule'=>'#ddd'],
  'minimal' => ['bg'=>'#ffffff','sidebar'=>'#f8fafc','head'=>'#0f172a','accent'=>'#0d9488','text'=>'#0f172a','sub'=>'#64748b','card'=>'rgba(0,0,0,0.02)','rule'=>'#e2e8f0'],
  'dark'    => ['bg'=>'#0a0a0a','sidebar'=>'#111','head'=>'#ffffff','accent'=>'#c9a84c','text'=>'#e5e5e5','sub'=>'#888','card'=>'rgba(255,255,255,0.04)','rule'=>'rgba(255,255,255,0.08)'],
  'accent'  => ['bg'=>'#fafafa','sidebar'=>'#0A2342','head'=>'#0A2342','accent'=>'#c9a84c','text'=>'#1a1a1a','sub'=>'#555','card'=>'rgba(10,35,66,0.04)','rule'=>'#dde'],
];
$t = $themes[$template] ?? $themes['modern'];
$isDark = in_array($template, ['modern','dark']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($resume['full_name']) ?> — Resume Preview</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/app.css">
<style>
  body { background: #111; }
  .preview-wrap { background: #1a1a1a; min-height: 100vh; }

  /* RESUME PAPER */
  .resume-paper {
    width: 850px;
    min-height: 1100px;
    margin: 0 auto;
    background: <?= $t['bg'] ?>;
    box-shadow: 0 40px 120px rgba(0,0,0,0.7);
    font-family: 'DM Sans', sans-serif;
    font-size: 9.5pt;
    color: <?= $t['text'] ?>;
    display: grid;
    grid-template-columns: 230px 1fr;
    position: relative;
    overflow: hidden;
  }

  /* SIDEBAR COLUMN */
  .r-sidebar {
    background: <?= $t['sidebar'] ?>;
    padding: 40px 22px;
    min-height: 100%;
    border-right: 1px solid <?= $t['rule'] ?>;
  }

  /* MAIN COLUMN */
  .r-main {
    padding: 40px 30px;
    background: <?= $t['bg'] ?>;
  }

  /* NAME BLOCK at top of main */
  .r-name {
    border-bottom: 2px solid <?= $t['accent'] ?>;
    padding-bottom: 18px;
    margin-bottom: 20px;
  }
  .r-name h1 {
    font-family: 'Syne', sans-serif;
    font-size: 22pt;
    font-weight: 800;
    color: <?= $t['head'] ?>;
    line-height: 1.1;
    margin-bottom: 4px;
  }
  .r-name .tagline {
    font-size: 9.5pt;
    color: <?= $t['accent'] ?>;
    font-weight: 500;
  }

  /* Section headings */
  .r-section-title {
    font-family: 'Syne', sans-serif;
    font-size: 7.5pt;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: <?= $t['accent'] ?>;
    margin: 18px 0 8px;
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .r-section-title::after {
    content: '';
    flex: 1;
    height: 1px;
    background: <?= $t['rule'] ?>;
  }

  /* Sidebar section headings */
  .r-sb-title {
    font-family: 'Syne', sans-serif;
    font-size: 7pt;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: <?= $isDark ? $t['accent'] : $t['head'] ?>;
    margin: 16px 0 8px;
    padding-bottom: 5px;
    border-bottom: 1px solid <?= $t['rule'] ?>;
  }

  /* Entry blocks */
  .r-entry { margin-bottom: 14px; }
  .r-entry-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 2px;
  }
  .r-entry-title {
    font-weight: 700;
    font-size: 9.5pt;
    color: <?= $t['head'] ?>;
    font-family: 'Syne', sans-serif;
  }
  .r-entry-org {
    font-weight: 600;
    font-size: 8.5pt;
    color: <?= $isDark ? $t['head'] : $t['accent'] ?>;
  }
  .r-entry-date {
    font-size: 7.8pt;
    color: <?= $t['sub'] ?>;
    white-space: nowrap;
    font-style: italic;
    flex-shrink: 0;
    font-family: 'DM Mono', monospace;
  }
  .r-entry-loc {
    font-size: 7.8pt;
    color: <?= $t['sub'] ?>;
    margin-bottom: 4px;
  }
  .r-entry-desc {
    font-size: 8.8pt;
    color: <?= $t['text'] ?>;
    line-height: 1.5;
    white-space: pre-wrap;
  }

  /* Bullets */
  .r-bullets { list-style: none; padding: 0; margin: 4px 0 0; }
  .r-bullets li {
    display: flex; gap: 6px;
    font-size: 8.8pt;
    color: <?= $t['text'] ?>;
    line-height: 1.5;
    margin-bottom: 3px;
  }
  .r-bullets li::before {
    content: '◆';
    color: <?= $t['accent'] ?>;
    font-size: 6pt;
    flex-shrink: 0;
    margin-top: 4px;
  }

  /* Sidebar contact items */
  .contact-item {
    display: flex; gap: 8px; margin-bottom: 6px;
    align-items: flex-start;
  }
  .contact-icon {
    color: <?= $t['accent'] ?>;
    font-size: 9pt;
    flex-shrink: 0;
    margin-top: 1px;
  }
  .contact-text {
    font-size: 8pt;
    color: <?= $t['sub'] ?>;
    word-break: break-all;
    line-height: 1.4;
  }

  /* Skill chips in sidebar */
  .sb-skill-chip {
    display: inline-block;
    background: <?= $isDark ? 'rgba(255,255,255,0.07)' : 'rgba(0,0,0,0.06)' ?>;
    border: 1px solid <?= $t['rule'] ?>;
    border-radius: 4px;
    padding: 2px 7px;
    font-size: 7.5pt;
    color: <?= $t['sub'] ?>;
    margin: 2px 2px 2px 0;
    line-height: 1.6;
  }

  /* Language bar */
  .lang-bar-track {
    height: 3px;
    background: <?= $isDark ? 'rgba(255,255,255,0.1)' : '#e2e8f0' ?>;
    border-radius: 3px;
    margin-top: 3px;
    overflow: hidden;
  }
  .lang-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, <?= $t['accent'] ?>, <?= $t['head'] ?>);
    border-radius: 3px;
  }

  /* Cert row */
  .cert-row {
    display: flex; justify-content: space-between; align-items: flex-start;
    gap: 8px; padding: 5px 0;
    border-bottom: 1px solid <?= $t['rule'] ?>;
    font-size: 8.5pt;
  }
  .cert-row:last-child { border-bottom: none; }

  /* Award row */
  .award-row {
    display: flex; align-items: flex-start; gap: 8px; margin-bottom: 8px;
  }

  .print-page-break { page-break-after: always; }

  @media print {
    body { background: white !important; }
    .preview-wrap { background: white !important; }
    .preview-toolbar { display: none !important; }
    .resume-paper { box-shadow: none; width: 100%; }
  }
</style>
</head>
<body>

<!-- PREVIEW TOOLBAR -->
<div class="preview-toolbar" style="position:sticky;top:0;z-index:100;background:rgba(15,15,15,0.95);backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,0.06);padding:12px 24px;display:flex;align-items:center;justify-content:space-between">
  <div style="display:flex;align-items:center;gap:16px">
    <a href="index.php" style="color:var(--slate);text-decoration:none;font-size:0.85rem">← Dashboard</a>
    <span style="color:rgba(255,255,255,0.15)">|</span>
    <span style="font-family:'Syne',sans-serif;font-weight:700;color:var(--gold);font-size:1rem">⬛ ResumeForge</span>
  </div>
  <div style="display:flex;gap:10px">
    <a href="builder.php?id=<?= $id ?>" class="btn btn-secondary" style="padding:8px 18px;font-size:0.82rem">
      ✏️ Edit Resume
    </a>
    <a href="export.php?id=<?= $id ?>" class="btn btn-teal" style="padding:8px 18px;font-size:0.82rem">
      ⬇ Export HTML
    </a>
    <button class="btn btn-primary" onclick="window.print()" style="padding:8px 18px;font-size:0.82rem">
      🖨 Print / PDF
    </button>
  </div>
</div>

<!-- PREVIEW AREA -->
<div class="preview-wrap" style="padding:40px 20px">
<div class="resume-paper" id="resume-paper">

  <!-- ── LEFT SIDEBAR ──────────────────────────────────────── -->
  <div class="r-sidebar">

    <!-- Contact -->
    <div class="r-sb-title" style="margin-top:0">Contact</div>
    <?php if ($resume['email']): ?>
    <div class="contact-item">
      <span class="contact-icon">✉</span>
      <span class="contact-text"><?= htmlspecialchars($resume['email']) ?></span>
    </div>
    <?php endif; ?>
    <?php if ($resume['phone']): ?>
    <div class="contact-item">
      <span class="contact-icon">☎</span>
      <span class="contact-text"><?= htmlspecialchars($resume['phone']) ?></span>
    </div>
    <?php endif; ?>
    <?php if ($resume['location']): ?>
    <div class="contact-item">
      <span class="contact-icon">⌂</span>
      <span class="contact-text"><?= htmlspecialchars($resume['location']) ?></span>
    </div>
    <?php endif; ?>
    <?php if ($resume['linkedin']): ?>
    <div class="contact-item">
      <span class="contact-icon">in</span>
      <span class="contact-text"><?= htmlspecialchars(preg_replace('#https?://(www\.)?linkedin\.com/in/#', '', $resume['linkedin'])) ?></span>
    </div>
    <?php endif; ?>
    <?php if ($resume['github']): ?>
    <div class="contact-item">
      <span class="contact-icon">⌥</span>
      <span class="contact-text"><?= htmlspecialchars(preg_replace('#https?://(www\.)?github\.com/#', '', $resume['github'])) ?></span>
    </div>
    <?php endif; ?>
    <?php if ($resume['website']): ?>
    <div class="contact-item">
      <span class="contact-icon">🌐</span>
      <span class="contact-text"><?= htmlspecialchars($resume['website']) ?></span>
    </div>
    <?php endif; ?>
    <?php if ($resume['dob']): ?>
    <div class="contact-item">
      <span class="contact-icon">◈</span>
      <span class="contact-text"><?= date('d M Y', strtotime($resume['dob'])) ?></span>
    </div>
    <?php endif; ?>

    <!-- Skills -->
    <?php if ($skills): ?>
    <div class="r-sb-title">Technical Skills</div>
    <?php foreach ($skills as $sg): ?>
      <div style="margin-bottom:10px">
        <div style="font-size:7.5pt;font-weight:600;color:<?= $t['sub'] ?>;margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">
          <?= htmlspecialchars($sg['category']) ?>
        </div>
        <?php foreach (array_filter(array_map('trim', explode(',', $sg['skill_list'] ?? ''))) as $sk): ?>
        <span class="sb-skill-chip"><?= htmlspecialchars($sk) ?></span>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <!-- Languages -->
    <?php if ($languages): ?>
    <div class="r-sb-title">Languages</div>
    <?php
    $profMap = [
      'Native'=>100,'C2 — Mastery'=>95,'C1 — Advanced'=>80,
      'B2 — Upper Intermediate'=>65,'B1 — Intermediate'=>50,
      'A2 — Elementary'=>30,'A1 — Beginner'=>15
    ];
    foreach ($languages as $l):
      $pct = $profMap[$l['proficiency']] ?? 50;
    ?>
    <div style="margin-bottom:8px">
      <div style="display:flex;justify-content:space-between;font-size:8pt">
        <span style="color:<?= $t['text'] ?>;font-weight:600"><?= htmlspecialchars($l['language']) ?></span>
        <span style="color:<?= $t['sub'] ?>"><?= htmlspecialchars(explode(' — ', $l['proficiency'])[0]) ?></span>
      </div>
      <div class="lang-bar-track">
        <div class="lang-bar-fill" style="width:<?= $pct ?>%"></div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <!-- Awards mini (sidebar) -->
    <?php if ($awards): ?>
    <div class="r-sb-title">Honours</div>
    <?php foreach ($awards as $aw): ?>
    <div style="margin-bottom:8px">
      <div style="font-size:8pt;font-weight:600;color:<?= $t['text'] ?>">
        🏆 <?= htmlspecialchars($aw['award_title']) ?>
      </div>
      <div style="font-size:7.5pt;color:<?= $t['sub'] ?>"><?= htmlspecialchars($aw['issuer']) ?></div>
      <?php if ($aw['award_date']): ?>
      <div style="font-size:7pt;color:<?= $t['sub'] ?>;font-style:italic"><?= htmlspecialchars($aw['award_date']) ?></div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

  </div><!-- end sidebar -->

  <!-- ── MAIN CONTENT ──────────────────────────────────────── -->
  <div class="r-main">

    <!-- Name + Tagline -->
    <div class="r-name">
      <h1><?= htmlspecialchars($resume['full_name']) ?></h1>
      <?php if ($resume['job_title']): ?>
      <div class="tagline"><?= htmlspecialchars($resume['job_title']) ?></div>
      <?php endif; ?>
    </div>

    <!-- Profile Summary -->
    <?php if ($resume['summary']): ?>
    <div class="r-section-title">Profile</div>
    <p style="font-size:8.8pt;line-height:1.6;color:<?= $t['text'] ?>;margin-bottom:4px">
      <?= nl2br(htmlspecialchars($resume['summary'])) ?>
    </p>
    <?php endif; ?>

    <!-- Education -->
    <?php if ($education): ?>
    <div class="r-section-title">Education</div>
    <?php foreach ($education as $e): ?>
    <div class="r-entry">
      <div class="r-entry-head">
        <div>
          <div class="r-entry-title"><?= htmlspecialchars($e['degree'] ?: $e['institution']) ?><?= $e['field'] ? ' — '.$e['field'] : '' ?></div>
          <div class="r-entry-org"><?= htmlspecialchars($e['institution']) ?></div>
        </div>
        <div class="r-entry-date"><?= htmlspecialchars(trim(($e['start_date']?:''). ($e['end_date'] ? ' – '.$e['end_date'] : ''))) ?></div>
      </div>
      <?php if ($e['gpa']): ?><div class="r-entry-loc">GPA: <?= htmlspecialchars($e['gpa']) ?></div><?php endif; ?>
      <?php if ($e['achievements']): ?><div class="r-entry-desc"><?= htmlspecialchars($e['achievements']) ?></div><?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <!-- Experience -->
    <?php if ($experience): ?>
    <div class="r-section-title">Professional Experience</div>
    <?php foreach ($experience as $e): ?>
    <div class="r-entry">
      <div class="r-entry-head">
        <div>
          <div class="r-entry-title"><?= htmlspecialchars($e['job_title']) ?></div>
          <div class="r-entry-org"><?= htmlspecialchars($e['company']) ?><?= $e['location'] ? ' · '.$e['location'] : '' ?></div>
        </div>
        <div class="r-entry-date">
          <?= htmlspecialchars($e['start_date']) ?>
          <?= $e['is_current'] ? ' – Present' : ($e['end_date'] ? ' – '.$e['end_date'] : '') ?>
        </div>
      </div>
      <?php if ($e['description']): ?>
      <ul class="r-bullets">
        <?php foreach (array_filter(array_map('trim', preg_split('/[\n•]+/', $e['description']))) as $line): ?>
        <li><?= htmlspecialchars($line) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <!-- Projects -->
    <?php if ($projects): ?>
    <div class="r-section-title">Projects</div>
    <?php foreach ($projects as $p): ?>
    <div class="r-entry">
      <div class="r-entry-head">
        <div>
          <div class="r-entry-title"><?= htmlspecialchars($p['title']) ?></div>
          <?php if ($p['tech_stack']): ?><div class="r-entry-org" style="font-size:7.8pt"><?= htmlspecialchars($p['tech_stack']) ?></div><?php endif; ?>
          <?php if ($p['url']): ?><div style="font-size:7.5pt;color:<?= $t['accent'] ?>"><?= htmlspecialchars($p['url']) ?></div><?php endif; ?>
        </div>
        <div class="r-entry-date"><?= htmlspecialchars(trim(($p['start_date']?:'').($p['end_date']?' – '.$p['end_date']:''))) ?></div>
      </div>
      <?php if ($p['description']): ?><div class="r-entry-desc"><?= htmlspecialchars($p['description']) ?></div><?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <!-- Certifications -->
    <?php if ($certifications): ?>
    <div class="r-section-title">Certifications & Courses</div>
    <?php foreach ($certifications as $c): ?>
    <div class="cert-row">
      <div>
        <div style="font-weight:600;color:<?= $t['text'] ?>"><?= htmlspecialchars($c['cert_name']) ?></div>
        <div style="font-size:7.8pt;color:<?= $t['sub'] ?>"><?= htmlspecialchars($c['issuer']) ?></div>
      </div>
      <div style="font-size:7.8pt;color:<?= $t['sub'] ?>;font-style:italic;white-space:nowrap"><?= htmlspecialchars($c['issue_date']) ?></div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <!-- Publications -->
    <?php if ($publications): ?>
    <div class="r-section-title">Publications</div>
    <?php foreach ($publications as $p): ?>
    <div class="r-entry">
      <span style="font-weight:600;color:<?= $t['head'] ?>"><?= htmlspecialchars($p['authors'] ?: $resume['full_name']) ?></span>
      <?php if ($p['pub_date']): ?><span style="color:<?= $t['sub'] ?>"> (<?= htmlspecialchars($p['pub_date']) ?>).</span><?php endif; ?>
      <em> <?= htmlspecialchars($p['pub_title']) ?>.</em>
      <?php if ($p['publisher']): ?><span style="color:<?= $t['sub'] ?>"><?= htmlspecialchars($p['publisher']) ?>.</span><?php endif; ?>
      <?php if ($p['url']): ?><span style="color:<?= $t['accent'] ?>"> <?= htmlspecialchars($p['url']) ?></span><?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <!-- Volunteering -->
    <?php if ($volunteering): ?>
    <div class="r-section-title">Leadership & Volunteering</div>
    <?php foreach ($volunteering as $v): ?>
    <div class="r-entry">
      <div class="r-entry-head">
        <div>
          <div class="r-entry-title"><?= htmlspecialchars($v['role']) ?></div>
          <div class="r-entry-org"><?= htmlspecialchars($v['organisation']) ?><?= $v['location'] ? ' · '.$v['location'] : '' ?></div>
        </div>
        <div class="r-entry-date">
          <?= htmlspecialchars($v['start_date']) ?>
          <?= $v['is_current'] ? ' – Present' : ($v['end_date'] ? ' – '.$v['end_date'] : '') ?>
        </div>
      </div>
      <?php if ($v['description']): ?>
      <ul class="r-bullets">
        <?php foreach (array_filter(array_map('trim', preg_split('/[\n•]+/', $v['description']))) as $line): ?>
        <li><?= htmlspecialchars($line) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <!-- Footer -->
    <div style="margin-top:30px;padding-top:12px;border-top:1px solid <?= $t['rule'] ?>;font-size:7.5pt;color:<?= $t['sub'] ?>;text-align:center;font-style:italic">
      References, writing samples & transcripts available upon request
    </div>

  </div><!-- end r-main -->
</div><!-- end resume-paper -->
</div><!-- end preview-wrap -->

<?php include 'watermark.php'; ?>
<div class="toast-container" id="toast-container"></div>
<script src="assets/js/builder.js"></script>
</body>
</html>
