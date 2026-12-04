# 🚀 AW Tour Operator - Deployment Guide

## 📋 Overview

**Domain:** https://aw-top.com  
**Hosting:** Hostinger (Shared/Business Hosting, no Node.js)  
**Deployment Method:** GitHub Auto-Deploy  
**Last Updated:** 4 Desember 2026, 14:05 WIB

---

## 🔄 Deployment Workflow

### **Standard Development → Production Flow**

```bash
# 1. Local Development
git checkout main
git pull origin main

# 2. Make Changes
# Edit code di resources/views, app/Http/Controllers, dll.

# 3. Build Assets (PENTING!)
npm install  # jika ada dependency baru
npm run build  # compile Tailwind CSS & Vite assets

# 4. Test Lokal
php artisan serve
# Buka http://localhost:8000 dan test semua fitur

# 5. Commit & Push
git add .
git commit -m "feat: add new feature XYZ"
git push origin main

# 6. Auto-Deploy
# Hostinger akan otomatis pull dari GitHub
# Assets di public/build/ sudah ter-commit, langsung ready

# 7. Verification
# Buka https://aw-top.com
# Test fitur yang baru ditambahkan
# Check error logs via Hostinger control panel
```

---

## ⚠️ CRITICAL RULES

### ❌ **JANGAN PERNAH:**
1. ~~Push ke main tanpa `npm run build`~~ → Assets akan broken
2. ~~Edit file langsung di server via FTP~~ → Git conflict
3. ~~Commit file `.env` ke GitHub~~ → Security risk
4. ~~Deploy tanpa test lokal dulu~~ → Production downtime

### ✅ **SELALU:**
1. **Build sebelum commit:** `npm run build`
2. **Test lokal dulu:** `php artisan serve`
3. **Clear cache setelah deploy:** `php artisan config:cache`
4. **Backup database sebelum migrate:** Export via phpMyAdmin

---

## 📦 Build Assets Checklist

### **Setiap Kali Edit File CSS/JS:**

```bash
# resources/css/app.css
# resources/js/app.js
# tailwind.config.js
# vite.config.js

# WAJIB jalankan:
npm run build

# Output:
# ✓ built in XXXms
# public/build/manifest.json
# public/build/assets/app-HASH.css
# public/build/assets/app-HASH.js
```

### **Verifikasi Build Success:**
```bash
# Check file size (harus > 0 bytes)
ls -lh public/build/assets/

# Expected output:
# app-BU690xNg.css  (~99KB)
# app-DMsN-rLE.js   (~50KB)
```

---

## 🔧 Post-Deploy Actions (di Server SSH)

### **Login SSH Hostinger:**
```bash
ssh u123456@aw-top.com -p 65002
# atau via Hostinger Control Panel → SSH Access
```

### **Post-Deploy Commands:**
```bash
cd domains/aw-top.com/public_html

# 1. Clear all caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# 2. Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 3. Run migrations (jika ada perubahan database)
php artisan migrate --force

# 4. Fix permissions (jika error 500)
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/

# 5. Check status
php artisan about
```

---

## 🗄️ Database Management

### **Backup Database (Before Migrate):**
```bash
# Via SSH:
php artisan db:backup  # jika ada package backup
# atau export via Hostinger phpMyAdmin

# Via phpMyAdmin:
1. Select database: u123456_awtour
2. Export → SQL format
3. Download ke lokal: backup_YYYYMMDD.sql
```

### **Run Migrations:**
```bash
# Check status dulu
php artisan migrate:status

# Run new migrations
php artisan migrate --force

# Rollback jika error
php artisan migrate:rollback --step=1
```

### **Seed Data (Development Only):**
```bash
# JANGAN jalankan di production jika sudah ada data!
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=DestinationSeeder
```

---

## 🐛 Troubleshooting Common Issues

### **Issue 1: Assets Not Loading (404 on CSS/JS)**
```bash
# Symptom: Halaman broken, no styling
# Solution:
1. Verify public/build/ ter-commit di GitHub
2. Check di server: ls -la public/build/assets/
3. Jika kosong: build ulang lokal, commit, push
4. Clear browser cache (Ctrl+Shift+R)
```

### **Issue 2: 500 Internal Server Error**
```bash
# Check logs:
tail -f storage/logs/laravel.log

# Common fixes:
chmod -R 755 storage/
php artisan config:cache
php artisan optimize:clear

# Check .env:
APP_DEBUG=false  # production harus false
APP_ENV=production
```

### **Issue 3: CSRF Token Mismatch**
```bash
# Symptom: Form submit error "419 Page Expired"
# Solution:
php artisan config:clear
php artisan cache:clear

# Check .env:
SESSION_DRIVER=database  # atau file
SESSION_DOMAIN=.aw-top.com
```

### **Issue 4: Database Connection Error**
```bash
# Check .env di server:
DB_CONNECTION=mysql  # atau pgsql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u123456_awtour
DB_USERNAME=u123456_awuser
DB_PASSWORD=correct_password

# Test connection:
php artisan tinker
>>> DB::connection()->getPdo();
```

### **Issue 5: Changes Not Reflecting**
```bash
# Browser cache issue:
# Hard refresh: Ctrl+Shift+R (Windows) / Cmd+Shift+R (Mac)

# Server cache issue:
php artisan config:clear
php artisan view:clear
php artisan route:clear
php artisan cache:clear
```

---

## 🔐 Security Checklist (Production)

### **.env Configuration:**
```env
# MUST BE SET:
APP_ENV=production
APP_DEBUG=false
APP_URL=https://aw-top.com

# CHANGE DEFAULT:
ADMIN_PATH=xxxx-secret-path-xxxx  # BUKAN "admin"

# STRONG CREDENTIALS:
DB_PASSWORD=complex_password_here

# EMAIL (jika diperlukan):
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=587
MAIL_USERNAME=noreply@aw-top.com
MAIL_PASSWORD=email_password
```

### **Admin Account Security:**
```bash
# Change default password:
php artisan tinker
>>> $admin = User::where('email', 'admin@awtour.com')->first();
>>> $admin->password = bcrypt('NewSecurePassword123!@#');
>>> $admin->save();
>>> exit
```

### **File Permissions:**
```bash
# Never 777!
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
chmod 644 .env
```

---

## 📊 Monitoring & Logs

### **View Application Logs:**
```bash
# Latest 50 lines:
tail -50 storage/logs/laravel.log

# Real-time log watching:
tail -f storage/logs/laravel.log

# Search specific error:
grep "ERROR" storage/logs/laravel.log
```

### **Check PHP Error Logs (Hostinger):**
```
Hostinger Control Panel → Files → Error Logs
/domains/aw-top.com/logs/error_log
```

### **Monitor Database Size:**
```bash
# Via SSH:
du -sh database/

# Via phpMyAdmin:
# Check table sizes di Information Schema
```

---

## 🔄 Rollback Strategy

### **Rollback Code (Git):**
```bash
# Check commit history:
git log --oneline -10

# Rollback to previous commit:
git reset --hard abc1234
git push origin main --force

# CAUTION: Ini akan overwrite production!
```

### **Rollback Database:**
```bash
# Restore from backup:
mysql -u username -p database_name < backup_20261204.sql

# Via phpMyAdmin:
1. Drop all tables
2. Import SQL file
```

---

## 📝 Deployment Checklist Template

### **Pre-Deployment:**
```
[ ] Pull latest main: git pull origin main
[ ] Install dependencies: npm install, composer install
[ ] Build assets: npm run build
[ ] Test lokal: php artisan serve
[ ] Check all pages: /, /destinations, /quotation/builder, /admin
[ ] Check responsive design: mobile, tablet, desktop
[ ] Database backup: export via phpMyAdmin
[ ] Check .env secrets not committed: git status
```

### **Deployment:**
```
[ ] git add .
[ ] git commit -m "descriptive message"
[ ] git push origin main
[ ] Verify GitHub Actions/Hostinger auto-deploy success
```

### **Post-Deployment:**
```
[ ] SSH to server
[ ] php artisan config:cache
[ ] php artisan route:cache
[ ] php artisan migrate --force (jika ada)
[ ] Check live site: https://aw-top.com
[ ] Test critical features: quotation form, admin login
[ ] Check error logs: tail storage/logs/laravel.log
[ ] Monitor for 10 minutes: watch for user reports
```

---

## 🎯 Quick Reference Commands

```bash
# === LOCAL DEVELOPMENT ===
php artisan serve              # Start dev server
npm run dev                    # Vite hot reload
npm run build                  # Production build
php artisan test               # Run tests

# === DEPLOYMENT ===
git add .
git commit -m "message"
git push origin main

# === SERVER (SSH) ===
php artisan migrate --force    # Run migrations
php artisan config:cache       # Cache config
php artisan optimize:clear     # Clear all caches
php artisan about              # System info

# === DEBUGGING ===
tail -f storage/logs/laravel.log
php artisan tinker
php artisan route:list
php artisan config:show database

# === MAINTENANCE MODE ===
php artisan down               # Enable maintenance
php artisan up                 # Disable maintenance
```

---

## 🆘 Emergency Contacts

**Developer:** [Your Name]  
**Hostinger Support:** https://www.hostinger.com/cpanel-login  
**GitHub Repo:** https://github.com/Agnshaaaa/aw-tour-operator  
**Domain Registrar:** Hostinger  

---

## 📌 Notes

1. **Assets Commit Strategy:** Karena Hostinger tidak support Node.js, kita commit `public/build/` ke Git. Ini acceptable untuk environment tanpa build tools.

2. **Git Attributes:** File `.gitattributes` sudah dikonfigurasi untuk treat build files sebagai binary, reducing diff noise.

3. **Cache Strategy:** Selalu clear cache setelah deploy untuk memastikan perubahan ter-reflect.

4. **Backup First:** Selalu backup database sebelum run migrations di production.

5. **Monitor Logs:** Check logs setelah deploy untuk catch errors early.

---

**Last Updated:** 4 Desember 2026, 14:05 WIB  
**Version:** 1.0.0
