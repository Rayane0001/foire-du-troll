# 🎪 La Foire du Troll

> **Laravel web application developed with feature-branch workflow and Agile/Scrum methodology. Built by a joyful team of Laravel developers who are used to working together!**

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)](https://php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)

![Project Preview](./image.png)

## 🚀 Quick Start

```bash
# Clone and setup everything
git clone https://github.com/Rayane0001/foire-du-troll.git
cd foire-du-troll

# Install dependencies and configure
composer install && npm install
cp .env.example .env
php artisan key:generate

# Setup database (SQLite)
touch database/database.sqlite

# Migrate and seed
php artisan migrate --seed

# Build assets and serve
npm run build && php artisan serve
```

**Access:** `http://127.0.0.1:8000`

### Development Mode

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev
```

## 👥 Team

| Member | Role |
|--------|------|
| **Samuel Tittelein** | Project Manager |
| **Théo Delaude** | Scrum Master |
| **Clément Goustiaux** | Developer |
| **Rayane Rousseau** | Developer |

## 🛠️ Development Workflow

### Git Strategy
**Feature Branch Workflow** - Each feature developed in dedicated branch before merging to `dev`. Completed versions merged from `dev` to `main`.

### Task Management
- Issues tracked on GitLab
- Team members self-assign during daily Scrum meetings
- Task distribution based on capacity and project needs

### Language Convention
- **English**: Code (variables, methods, functions, classes, packages), documentation
- **French**: README, GitLab issues/comments, code comments, communication

## 🏗️ Tech Stack

**Backend:**
- Laravel 10.x
- PHP 8.1+
- SQLite/MySQL/PostgreSQL

**Frontend:**
- Vite
- TailwindCSS
- JavaScript

**Development:**
- Composer 2.0+
- Node.js 18.x+
- NPM 9.x+

## 📈 Project Highlights

✅ **Agile Methodology** - Scrum with daily meetings  
✅ **Feature Branch Workflow** - Clean version control  
✅ **Modern Stack** - Laravel + Vite + TailwindCSS  
✅ **Team Collaboration** - Organized task distribution  
✅ **Best Practices** - Code standards and documentation

## 🔧 Database Configuration

**SQLite (Default):**
```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

**MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

---

<div align="center">

**Developed with Laravel using Agile/Scrum methodology**

[⭐ Star this repository](https://github.com/Rayane0001/foire-du-troll)

</div>
