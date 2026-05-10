# ⬛ ResumeForge

> **A beautiful, full-stack resume builder with a guided multi-step wizard — built with PHP, MySQL, Tailwind CSS & JavaScript.**

<div align="center">

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)
![Open Source](https://img.shields.io/badge/Open%20Source-%E2%9D%A4-red?style=for-the-badge)

**Made with ❤️ by [Samiullah Mohammadi](https://github.com/callmearab)**

</div>

---

## ✨ What is ResumeForge?

**ResumeForge** is a free, open-source, self-hosted resume generator that runs on your local machine using XAMPP. No subscriptions. No data sent to the cloud. Everything is stored in your own MySQL database.

It features a **9-step guided wizard** that asks you the right questions — so you can build a professional, scholarship-ready, or job-application resume in minutes, not hours.

---

## 🖼️ Features

- 🧙 **9-Step Wizard** — guided questions for every section of your resume
- 💾 **Autosave** — saves automatically every ~2 seconds as you type
- 🎨 **5 Premium Templates** — Modern Dark, Classic, Minimal, Dark Pro, Prestige
- 📦 **9 Resume Sections** — Personal, Education, Experience, Skills, Projects, Certifications, Languages, Publications, Awards & Volunteering
- 👁️ **Live Preview** — see your finished resume instantly
- ⬇️ **Export to HTML** — download a self-contained file, print to PDF from browser
- ✏️ **Edit Anytime** — load any saved resume back into the builder
- 🗑️ **Delete Resumes** — manage all your resumes from the dashboard
- ⌨️ **Keyboard Navigation** — `Alt + ←` / `Alt + →` to move between steps
- 🚫 **No cloud, no login, no tracking** — 100% local and private
- ❤️ **Watermark on UI only** — never appears on the actual printed resume

---

## 🗂️ Project Structure

```
resume-generator/
├── index.php           → Dashboard — view, create, delete resumes
├── builder.php         → 9-step animated wizard builder
├── preview.php         → Live resume preview (all templates)
├── export.php          → Download resume as standalone HTML file
├── save.php            → AJAX endpoint: save / update resume
├── get_resume.php      → AJAX endpoint: fetch resume data for editing
├── delete.php          → AJAX endpoint: delete a resume
├── config.php          → Database connection configuration
├── watermark.php       → Site watermark (UI only, never on resume)
├── db.sql              → Full MySQL database schema
└── assets/
    ├── css/app.css     → Main stylesheet with animations & design system
    └── js/builder.js   → Wizard engine, autosave, dynamic cards, chips
```

---

## 🚀 Installation

### Requirements
- [XAMPP](https://www.apachefriends.org/) (PHP 8.0+ & MySQL 5.7+)
- A modern web browser (Chrome, Firefox, Edge)
- Internet connection (for Google Fonts + Tailwind CDN)

---

### Step 1 — Clone or Download

**Clone via Git:**
```bash
git clone https://github.com/callmearab/resumeforge.git
```

**Or download the ZIP** from the green **Code** button above.

---

### Step 2 — Copy to XAMPP

Place the `resume-generator` folder inside your XAMPP `htdocs` directory:

```
# Windows
C:\xampp\htdocs\resume-generator\

# macOS
/Applications/XAMPP/htdocs/resume-generator/

# Linux
/opt/lampp/htdocs/resume-generator/
```

---

### Step 3 — Start XAMPP

Open the XAMPP Control Panel and start both:
- ✅ **Apache**
- ✅ **MySQL**

---

### Step 4 — Create the Database

**Option A — phpMyAdmin (recommended):**
1. Go to `http://localhost/phpmyadmin`
2. Click **Import** in the top menu
3. Click **Choose File** → select `db.sql`
4. Click **Go**

**Option B — MySQL CLI:**
```bash
mysql -u root -p < db.sql
```

---

### Step 5 — Configure (if needed)

Open `config.php` and update your credentials if your MySQL has a password:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');    // ← your password here
define('DB_NAME', 'resume_generator');
```

---

### Step 6 — Open the App 🎉

```
http://localhost/resume-generator/
```

---

## 🎨 Templates

| Template | Style | Best For |
|----------|-------|----------|
| **Modern** | Dark navy + teal + gold | Tech / CS roles |
| **Classic** | Warm off-white, serif | Academia & research |
| **Minimal** | Clean white, simple | Any industry |
| **Dark Pro** | Pure black, bold type | Developers |
| **Prestige** | Navy + gold, two-column | Scholarships |

---

## ⌨️ Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Alt + →` | Next step |
| `Alt + ←` | Previous step |

---

## 🖨️ Exporting to PDF

1. Open your resume preview
2. Click **Print / PDF** in the toolbar (or `Ctrl + P`)
3. Set **Destination** to **Save as PDF**
4. Set margins to **None** for best output
5. Click **Save**

---

## 🗄️ Database Schema

The system uses **9 relational tables** — all linked to a central `resumes` table:

```
resumes          → master record (personal info, template)
education        → education entries
experience       → work experience entries
skills           → skill categories + skill lists
projects         → project entries
certifications   → certificate entries
languages        → language + proficiency
publications     → books, papers, articles
awards           → honours and awards
volunteering     → volunteering and leadership roles
```

---

## 🤝 Contributing

Contributions are welcome! Here's how:

1. **Fork** this repository
2. **Create** a new branch: `git checkout -b feature/your-feature`
3. **Commit** your changes: `git commit -m "Add: your feature"`
4. **Push** to the branch: `git push origin feature/your-feature`
5. **Open a Pull Request**

### Ideas for contributions
- [ ] PDF generation server-side (with mPDF or TCPDF)
- [ ] User authentication (login system)
- [ ] More templates
- [ ] Import from LinkedIn
- [ ] Dark/light mode toggle
- [ ] Resume scoring / ATS checker
- [ ] Multi-language UI (Dari, Pashto, etc.)

---

## 🐛 Reporting Bugs

Found a bug? [Open an issue](https://github.com/callmearab/resumeforge/issues) with:
- What you expected to happen
- What actually happened
- Your PHP / MySQL / XAMPP version
- Screenshots if possible

---

## 📄 License

This project is licensed under the **MIT License** — free to use, modify, and distribute.

```
MIT License

Copyright (c) 2026 Samiullah Mohammadi

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT.
```

---

## 👤 Author

**Samiullah Mohammadi**
- 🌐 GitHub: [@callmearab](https://github.com/callmearab)
- 💼 LinkedIn: [samimuhammadi](https://linkedin.com/in/samimuhammadi)
- 📧 Email: samimohammadi@mail.ru
- 📍 Kunduz, Afghanistan

---

<div align="center">

**If this project helped you, please consider giving it a ⭐ star on GitHub!**

Made with ❤️ by **Samiullah Mohammadi**

</div>
