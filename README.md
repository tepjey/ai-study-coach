<div align="center">

# AI Study Coach

**Diagnose How You Study, Then Fix It**

A Laravel + MySQL web-based study management system built for **BICS 2306 Software Engineering (Semester 1, 2026/2027 — Section 5)** at Kulliyyah of ICT, IIUM.

<p>
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13" />
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3" />
  <img src="https://img.shields.io/badge/MySQL-8.4-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL 8.4" />
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white" alt="Bootstrap 5" />
  <img src="https://img.shields.io/badge/Course-BICS%202306-0F766E?style=flat-square" alt="BICS 2306" />
</p>

</div>

---

## Overview

**AI Study Coach** helps university students replace passive study habits (like rereading and highlighting) with **evidence-based learning techniques** (*Practice Testing, Spaced Practice, Elaborative Questioning, Self-Explanation, and Interleaving*). Study plans and flashcards are grounded strictly in each student's uploaded lecture notes and stored persistently in MySQL.

## Core Modules (CRUD)

| # | Module | Route | Capabilities |
| :-: | :--- | :--- | :--- |
| **1** | **Study Habit Profile Management** | `/profiles` | 7-question study-habit quiz, evidence-based technique recommendations, full CRUD |
| **2** | **Study Notes Management** | `/notes` | Organize subject lecture notes & key topics in MySQL, full CRUD |
| **3** | **Weekly Study Plan Management** *(Main Use Case `UC-03`)* | `/plans` | Generate week-by-week schedules (<50 min blocks), adjust next 3 days from practice feedback, full CRUD |
| **4** | **Flashcards & Practice Questions** | `/flashcards` | Create or auto-generate notes-grounded flashcards & questions with source citations, full CRUD |

---

## Tech Stack

<p align="center">
  <img src="https://skillicons.dev/icons?i=php,laravel,mysql,html,css,bootstrap,git&perline=7" alt="Tech Stack" />
</p>

- **Framework:** Laravel (v13.x)
- **Database:** MySQL (v8.4)
- **Server:** Laragon / XAMPP
- **Frontend:** PHP, HTML5, CSS3, Bootstrap 5.3
- **Browser:** Google Chrome

---

## Quick Start

### Option A: One-Click Launcher (Windows + Laragon)
Double-click **`Start_AI_Study_Coach.bat`** in the repository root. It automatically:
1. Starts **MySQL** on port `3306` (if not already running)
2. Starts **Laravel** (`php artisan serve`) at `http://127.0.0.1:8000`
3. Opens `http://127.0.0.1:8000` in **Google Chrome**

### Option B: Manual Setup
```bash
# 1. Install PHP dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Configure MySQL in .env (DB_CONNECTION=mysql, DB_DATABASE=ai_study_coach)
#    and create the database in MySQL, then run migrations + sample seed data:
php artisan migrate --seed

# 4. Start the development server
php artisan serve
```

Then open **Google Chrome** at `http://127.0.0.1:8000`.

---

## Project Structure

```text
ai-study-coach/
├── app/
│   ├── Http/Controllers/
│   │   ├── StudyProfileController.php
│   │   ├── StudyNoteController.php
│   │   ├── WeeklyStudyPlanController.php
│   │   └── FlashcardController.php
│   └── Models/
│       ├── StudyProfile.php
│       ├── StudyNote.php
│       ├── WeeklyStudyPlan.php
│       └── Flashcard.php
├── database/
│   ├── migrations/2026_12_14_000001_create_study_coach_tables.php
│   └── seeders/DatabaseSeeder.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── dashboard.blade.php
│   ├── profiles/ | notes/ | plans/ | flashcards/
├── routes/web.php
└── Start_AI_Study_Coach.bat
```

---

## Group 7 — AuraMind (Section 5)

| Name | Matric No. | Role |
| :--- | :---: | :--- |
| **Muhammad A'thif Uzair bin Shaedin** | `2514847` | Group Leader, Backend & Weekly Study Plan Module |
| **Syahiran Naqeeb bin Sarifulnazwan** | `2515827` | Requirements & Study Habit Profile Module |
| **Muhamad Ammar Wafiy bin Mohd Elmi Izha** | `2516641` | Architecture, Class Diagrams & Study Notes Module |
| **Muhammad Izz Nazhan bin Yuhanis** | `2514135` | UI/UX Design & Flashcards Module |
| **Umar bin Aziz** | `2517039` | Elicitation, QA Testing & Reflection |

---

## References & Disclaimer

- Dunlosky, J., Rawson, K. A., Marsh, E. J., Nathan, M. J., & Willingham, D. T. (2013). Improving students' learning with effective learning techniques. *Psychological Science in the Public Interest*, 14(1), 4–58.
- Pashler, H., McDaniel, M., Rohrer, D., & Bjork, R. (2008). Learning styles: Concepts and evidence. *Psychological Science in the Public Interest*, 9(3), 105–119.

> **Disclaimer:** Study plans and flashcards are study aids grounded in your uploaded notes; always verify against official course materials.
