<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ResumeForge — Builder</title>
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
  <div style="display:flex;align-items:center;gap:16px">
    <div class="autosave-badge" id="autosave-badge">
      <span class="dot"></span> Saved
    </div>
    <button class="btn btn-secondary" onclick="Autosave.save()" style="padding:8px 18px;font-size:0.82rem">
      💾 Save Draft
    </button>
  </div>
</nav>

<!-- WIZARD LAYOUT -->
<div class="wizard-container" style="position:relative;z-index:1">

  <!-- ── SIDEBAR ── -->
  <aside class="wizard-sidebar">
    <!-- Progress -->
    <div class="wizard-progress">
      <div class="wizard-progress-label">
        <span>Progress</span>
        <span id="progress-label">Step 1 / 9</span>
      </div>
      <div class="progress-bar-track">
        <div class="progress-bar-fill" id="progress-fill" style="width:0%"></div>
      </div>
    </div>

    <!-- Step nav -->
    <ul class="step-nav">
      <?php
      $steps = [
        ['icon'=>'👤','label'=>'Personal Info'],
        ['icon'=>'🎓','label'=>'Education'],
        ['icon'=>'💼','label'=>'Experience'],
        ['icon'=>'⚡','label'=>'Skills'],
        ['icon'=>'🚀','label'=>'Projects'],
        ['icon'=>'📜','label'=>'Certifications'],
        ['icon'=>'🌐','label'=>'Languages'],
        ['icon'=>'🏆','label'=>'Publications & Awards'],
        ['icon'=>'🎨','label'=>'Template & Preview'],
      ];
      foreach ($steps as $i => $s):
        $n = $i + 1;
      ?>
      <li class="step-nav-item <?= $n===1?'active':'' ?>" onclick="Wizard.goTo(<?= $n ?>)">
        <span class="step-bullet"><?= $n ?></span>
        <div>
          <div class="step-nav-label"><?= $s['label'] ?></div>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>

    <!-- Keyboard hint -->
    <div style="margin-top:auto;padding-top:2rem;font-size:0.72rem;color:var(--slate);font-family:var(--font-mono)">
      Alt + ← / → to navigate
    </div>
  </aside>

  <!-- ── MAIN CONTENT ── -->
  <main class="wizard-main">

<!-- ═══════════════════════════════════════════════════════════
     STEP 1: PERSONAL INFO
═══════════════════════════════════════════════════════════ -->
<div class="step-panel active" id="step-1">
  <div class="step-header">
    <div class="step-number">STEP 01</div>
    <h2 class="step-title">Personal Information</h2>
    <p class="step-desc">Your name, contact details, and professional summary.</p>
  </div>

  <form id="form-personal">
    <div class="form-group">
      <label class="form-label">Resume Title (internal label)</label>
      <input type="text" class="form-input" name="resume_title" placeholder="e.g. CS Scholarship Application 2025">
    </div>
    <div class="grid-2">
      <div class="form-group">
        <label class="form-label">Full Name *</label>
        <input type="text" class="form-input" name="full_name" placeholder="Samiullah Mohammadi" required>
      </div>
      <div class="form-group">
        <label class="form-label">Professional Title / Headline</label>
        <input type="text" class="form-input" name="job_title" placeholder="Software Engineer & CS Educator">
      </div>
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" class="form-input" name="email" placeholder="name@email.com">
      </div>
      <div class="form-group">
        <label class="form-label">Phone Number</label>
        <input type="tel" class="form-input" name="phone" placeholder="+93 XXX XXX XXXX">
      </div>
      <div class="form-group">
        <label class="form-label">City / Country</label>
        <input type="text" class="form-input" name="location" placeholder="Kunduz, Afghanistan">
      </div>
      <div class="form-group">
        <label class="form-label">Date of Birth</label>
        <input type="date" class="form-input" name="dob">
      </div>
      <div class="form-group">
        <label class="form-label">LinkedIn Profile URL</label>
        <input type="url" class="form-input" name="linkedin" placeholder="https://linkedin.com/in/...">
      </div>
      <div class="form-group">
        <label class="form-label">GitHub Profile URL</label>
        <input type="url" class="form-input" name="github" placeholder="https://github.com/...">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Personal Website / Portfolio</label>
      <input type="url" class="form-input" name="website" placeholder="https://yoursite.com">
    </div>
    <div class="form-group">
      <label class="form-label">Professional Summary / Profile Statement</label>
      <textarea class="form-textarea" name="summary" rows="5"
        placeholder="Write a powerful 3–5 sentence summary of who you are, what you bring, and what drives you. This is the first thing reviewers read — make it unforgettable."></textarea>
      <div class="text-xs text-slate-500 mt-1">Tip: Focus on impact, uniqueness, and your mission.</div>
    </div>
  </form>
</div>

<!-- ═══════════════════════════════════════════════════════════
     STEP 2: EDUCATION
═══════════════════════════════════════════════════════════ -->
<div class="step-panel" id="step-2">
  <div class="step-header">
    <div class="step-number">STEP 02</div>
    <h2 class="step-title">Education</h2>
    <p class="step-desc">List all your degrees, diplomas, and academic qualifications.</p>
  </div>
  <div data-section="education" id="education-container">
    <button class="btn-add-entry" onclick="addEntry('education', {defaultTitle:'New Education Entry'})">
      + Add Education Entry
    </button>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     STEP 3: WORK EXPERIENCE
═══════════════════════════════════════════════════════════ -->
<div class="step-panel" id="step-3">
  <div class="step-header">
    <div class="step-number">STEP 03</div>
    <h2 class="step-title">Work Experience</h2>
    <p class="step-desc">Include jobs, internships, freelance, and teaching roles.</p>
  </div>
  <div data-section="experience" id="experience-container">
    <button class="btn-add-entry" onclick="addEntry('experience', {defaultTitle:'New Experience Entry'})">
      + Add Work Experience
    </button>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     STEP 4: SKILLS
═══════════════════════════════════════════════════════════ -->
<div class="step-panel" id="step-4">
  <div class="step-header">
    <div class="step-number">STEP 04</div>
    <h2 class="step-title">Technical & Professional Skills</h2>
    <p class="step-desc">Group skills by category. Press Enter or comma to add each skill.</p>
  </div>
  <div id="skills-container">
    <button class="btn-add-entry" onclick="addSkillGroup()">
      + Add Skill Category
    </button>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     STEP 5: PROJECTS
═══════════════════════════════════════════════════════════ -->
<div class="step-panel" id="step-5">
  <div class="step-header">
    <div class="step-number">STEP 05</div>
    <h2 class="step-title">Projects</h2>
    <p class="step-desc">Showcase your best work — live projects, GitHub repos, academic projects.</p>
  </div>
  <div data-section="projects" id="projects-container">
    <button class="btn-add-entry" onclick="addEntry('projects', {defaultTitle:'New Project'})">
      + Add Project
    </button>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     STEP 6: CERTIFICATIONS
═══════════════════════════════════════════════════════════ -->
<div class="step-panel" id="step-6">
  <div class="step-header">
    <div class="step-number">STEP 06</div>
    <h2 class="step-title">Certifications & Courses</h2>
    <p class="step-desc">Online courses, professional certificates, licenses.</p>
  </div>
  <div data-section="certifications" id="certifications-container">
    <button class="btn-add-entry" onclick="addEntry('certifications', {defaultTitle:'New Certificate'})">
      + Add Certification
    </button>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     STEP 7: LANGUAGES
═══════════════════════════════════════════════════════════ -->
<div class="step-panel" id="step-7">
  <div class="step-header">
    <div class="step-number">STEP 07</div>
    <h2 class="step-title">Languages</h2>
    <p class="step-desc">List all languages you speak and your proficiency level.</p>
  </div>
  <div data-section="languages" id="languages-container">
    <button class="btn-add-entry" onclick="addEntry('languages', {defaultTitle:'New Language'})">
      + Add Language
    </button>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     STEP 8: PUBLICATIONS, AWARDS & VOLUNTEERING
═══════════════════════════════════════════════════════════ -->
<div class="step-panel" id="step-8">
  <div class="step-header">
    <div class="step-number">STEP 08</div>
    <h2 class="step-title">Publications, Awards & Volunteering</h2>
    <p class="step-desc">Academic publications, honours, community work. Add only what's relevant.</p>
  </div>

  <h3 class="text-sm font-semibold text-amber-400 mb-3 mt-1" style="font-family:'Syne',sans-serif;letter-spacing:.05em">PUBLICATIONS</h3>
  <div data-section="publications" id="publications-container">
    <button class="btn-add-entry" onclick="addEntry('publications', {defaultTitle:'New Publication'})">
      + Add Publication / Book / Paper
    </button>
  </div>

  <h3 class="text-sm font-semibold text-amber-400 mb-3 mt-6" style="font-family:'Syne',sans-serif;letter-spacing:.05em">AWARDS & HONOURS</h3>
  <div data-section="awards" id="awards-container">
    <button class="btn-add-entry" onclick="addEntry('awards', {defaultTitle:'New Award'})">
      + Add Award / Honour
    </button>
  </div>

  <h3 class="text-sm font-semibold text-amber-400 mb-3 mt-6" style="font-family:'Syne',sans-serif;letter-spacing:.05em">VOLUNTEERING & COMMUNITY</h3>
  <div data-section="volunteering" id="volunteering-container">
    <button class="btn-add-entry" onclick="addEntry('volunteering', {defaultTitle:'New Volunteering Role'})">
      + Add Volunteering / Leadership Role
    </button>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════
     STEP 9: TEMPLATE SELECTION
═══════════════════════════════════════════════════════════ -->
<div class="step-panel" id="step-9">
  <div class="step-header">
    <div class="step-number">STEP 09</div>
    <h2 class="step-title">Choose Your Template</h2>
    <p class="step-desc">Select a design. All templates are ATS-friendly and professionally crafted.</p>
  </div>

  <div class="template-grid mb-8">
    <?php
    $templates = [
      ['modern',  'Modern',   'tmpl-modern',  '◈ Recommended — Dark navy, teal & gold accents. Best for CS & tech.'],
      ['classic', 'Classic',  'tmpl-classic', 'Warm off-white. Professional serif layout. Great for academia.'],
      ['minimal', 'Minimal',  'tmpl-minimal', 'Clean white. Ultra-clean lines. Works for any industry.'],
      ['dark',    'Dark Pro',  'tmpl-dark',   'Pure black. Bold typography. Developer-first aesthetic.'],
      ['accent',  'Prestige', 'tmpl-accent',  'Navy & gold. Premium scholarship-ready layout.'],
    ];
    foreach ($templates as [$key, $name, $cls, $desc]):
    ?>
    <div class="template-card <?= $key==='modern'?'selected':'' ?>"
         data-template="<?= $key ?>"
         onclick="selectTemplate(this)"
         title="<?= htmlspecialchars($desc) ?>">
      <div class="template-thumb">
        <div class="<?= $cls ?>" style="width:100%;display:flex;flex-direction:column;padding:12px;gap:6px">
          <div style="height:8px;width:60%;border-radius:3px;background:rgba(255,255,255,0.2)"></div>
          <div style="height:4px;width:40%;border-radius:2px;background:rgba(255,255,255,0.12)"></div>
          <div style="height:1px;background:rgba(255,255,255,0.1);margin:4px 0"></div>
          <?php for($j=0;$j<5;$j++): ?>
          <div style="height:3px;width:<?= [90,75,85,65,80][$j] ?>%;border-radius:2px;background:rgba(255,255,255,0.1)"></div>
          <?php endfor; ?>
        </div>
      </div>
      <div class="template-name"><?= $name ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="glass-card p-5 mb-6">
    <h3 class="text-sm font-bold text-amber-400 mb-3" style="font-family:'Syne',sans-serif">Ready to generate your resume?</h3>
    <p class="text-slate-400 text-sm mb-0">
      Click <strong class="text-white">Save & Preview</strong> to save all your data and see your finished resume.
      You can return to edit at any time.
    </p>
  </div>
</div>

<!-- ── NAVIGATION BAR ── -->
<div class="wizard-nav-bar">
  <button class="btn btn-secondary" id="btn-prev" onclick="Wizard.prev()">
    ← Previous
  </button>
  <div style="display:flex;gap:10px;align-items:center">
    <button class="btn btn-teal" id="btn-next" onclick="Wizard.next()">
      Next Step →
    </button>
    <button class="btn btn-primary" id="btn-save-final" style="display:none" onclick="saveFinal()">
      ◆ Save & Preview Resume
    </button>
  </div>
</div>

  </main><!-- end wizard-main -->
</div><!-- end wizard-container -->

<?php include 'watermark.php'; ?>
<!-- TOAST -->
<div class="toast-container" id="toast-container"></div>

<script src="assets/js/builder.js"></script>
</body>
</html>
