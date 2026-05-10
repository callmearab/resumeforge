<?php
require_once 'config.php';
$db = getDB();
$resumes = $db->query("SELECT * FROM resumes ORDER BY updated_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ResumeForge — Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body>

<!-- BACKGROUND -->
<div class="bg-canvas">
  <div class="bg-orb"></div>
  <div class="bg-orb"></div>
  <div class="bg-orb"></div>
  <div class="bg-grid"></div>
</div>

<!-- NAVBAR -->
<nav class="navbar">
  <a href="index.php" class="navbar-brand">⬛ ResumeForge</a>
  <a href="builder.php" class="btn btn-primary">+ Create New Resume</a>
</nav>

<!-- HERO -->
<div class="relative z-10 text-center py-20 px-6 fade-in">
  <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 rounded-full px-4 py-1.5 text-xs text-amber-400 font-mono mb-6 fade-in-d1">
    ◆ AI-POWERED RESUME BUILDER
  </div>
  <h1 class="font-display text-5xl md:text-6xl font-bold mb-4 fade-in-d2" style="font-family:'Syne',sans-serif">
    Build Resumes That
    <span class="gradient-text block">Get You Hired</span>
  </h1>
  <p class="text-slate-400 text-lg max-w-xl mx-auto mb-8 fade-in-d3">
    A guided multi-step wizard to craft professional, scholarship-ready resumes in minutes.
  </p>
  <div class="flex gap-4 justify-center fade-in-d4">
    <a href="builder.php" class="btn btn-primary text-base px-8 py-3">
      ◆ Build New Resume
    </a>
    <?php if ($resumes): ?>
    <a href="#my-resumes" class="btn btn-secondary text-base px-8 py-3">
      View My Resumes
    </a>
    <?php endif; ?>
  </div>
</div>

<!-- FEATURES ROW -->
<div class="relative z-10 max-w-5xl mx-auto px-6 mb-16">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php
    $features = [
      ['◈', 'Step-by-Step Wizard', '9 guided sections — Personal, Education, Experience, Skills, Projects, Certs, Languages, Publications, Awards'],
      ['◆', 'Multiple Templates',  'Choose from Modern, Classic, Minimal, Dark, and Accent — all ATS-friendly and beautiful'],
      ['⬛', 'Live Preview & Export', 'Preview your resume instantly and download as a clean HTML file ready for PDF conversion'],
    ];
    foreach ($features as [$icon, $title, $desc]):
    ?>
    <div class="glass-card p-6 fade-in">
      <div class="text-2xl mb-3" style="color:var(--gold)"><?= $icon ?></div>
      <h3 class="font-bold text-white mb-2" style="font-family:'Syne',sans-serif"><?= $title ?></h3>
      <p class="text-slate-400 text-sm leading-relaxed"><?= $desc ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- MY RESUMES -->
<?php if ($resumes): ?>
<div class="relative z-10 max-w-5xl mx-auto px-6 pb-20" id="my-resumes">
  <div class="flex items-center justify-between mb-6">
    <h2 class="text-2xl font-bold" style="font-family:'Syne',sans-serif">My Resumes</h2>
    <span class="text-sm text-slate-500 font-mono"><?= count($resumes) ?> saved</span>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php foreach ($resumes as $r): ?>
    <div class="glass-card resume-card p-5 fade-in">
      <!-- Template badge -->
      <div class="flex items-center justify-between mb-3">
        <span class="inline-block text-xs font-mono px-2 py-0.5 rounded-full bg-white/5 border border-white/10 text-amber-400">
          <?= htmlspecialchars($r['template']) ?>
        </span>
        <span class="text-xs text-slate-500 font-mono">
          <?= date('d M Y', strtotime($r['updated_at'])) ?>
        </span>
      </div>
      <!-- Name -->
      <h3 class="text-lg font-bold text-white mb-0.5" style="font-family:'Syne',sans-serif">
        <?= htmlspecialchars($r['full_name']) ?>
      </h3>
      <p class="text-sm text-teal-400 mb-1"><?= htmlspecialchars($r['job_title'] ?: '—') ?></p>
      <p class="text-xs text-slate-500 mb-4 font-mono"><?= htmlspecialchars($r['title']) ?></p>
      <!-- Actions -->
      <div class="flex gap-2 flex-wrap">
        <a href="preview.php?id=<?= $r['id'] ?>" class="btn btn-teal" style="padding:8px 14px;font-size:0.8rem">
          👁 Preview
        </a>
        <a href="builder.php?id=<?= $r['id'] ?>" class="btn btn-secondary" style="padding:8px 14px;font-size:0.8rem">
          ✏️ Edit
        </a>
        <button class="btn btn-danger" onclick="deleteResume(<?= $r['id'] ?>, this)" style="margin-left:auto">
          🗑
        </button>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php else: ?>
<div class="relative z-10 max-w-md mx-auto text-center pb-20 px-6">
  <div class="glass-card p-10">
    <div class="text-5xl mb-4">📄</div>
    <h3 class="text-xl font-bold mb-2" style="font-family:'Syne',sans-serif">No resumes yet</h3>
    <p class="text-slate-400 text-sm mb-6">Create your first resume to get started.</p>
    <a href="builder.php" class="btn btn-primary">+ Create Resume</a>
  </div>
</div>
<?php endif; ?>

<!-- TOAST -->
<?php include 'watermark.php'; ?>
<div class="toast-container" id="toast-container"></div>

<script src="assets/js/builder.js"></script>
<script>
async function deleteResume(id, btn) {
  if (!confirm('Delete this resume? This cannot be undone.')) return;
  const card = btn.closest('.glass-card');
  card.style.opacity = '0.4';
  card.style.pointerEvents = 'none';
  const res  = await fetch(`delete.php?id=${id}`);
  const json = await res.json();
  if (json.success) {
    card.style.animation = 'step-out 0.3s ease forwards';
    setTimeout(() => { card.remove(); Toast.show('Resume deleted', 'info'); }, 280);
  }
}
Toast.init();
</script>
</body>
</html>
