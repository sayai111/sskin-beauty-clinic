# 🚀 QUICK GUIDE: Deploy ke Render

## Langkah Cepat (10 Menit)

### 1️⃣ Buat Database
- Login https://render.com
- New + → PostgreSQL
- Name: `sskin-database`
- Plan: Free
- Click "Create"
- **SIMPAN CONNECTION STRING!**

### 2️⃣ Import Database
```bash
# Via psql:
psql "CONNECTION_STRING_DARI_RENDER" < edoc_postgresql.sql

# Atau via TablePlus/DBeaver GUI
```

### 3️⃣ Push ke GitHub
```bash
git init
git add .
git commit -m "Deploy to Render"
git remote add origin https://github.com/USERNAME/sskin-app.git
git push -u origin main
```

### 4️⃣ Deploy Web Service
- Dashboard → New + → Web Service
- Connect GitHub repo
- Name: `sskin-beauty-clinic`
- Runtime: Detected automatically (PHP)
- Branch: `main`
- Plan: Free

### 5️⃣ Set Environment Variables
```
DATABASE_URL = postgres://user:pass@host:port/edoc
APP_URL = https://sskin-beauty-clinic.onrender.com
SMTP_HOST = smtp.gmail.com
SMTP_PORT = 587
SMTP_USERNAME = your-email@gmail.com
SMTP_PASSWORD = your-app-password
```

### 6️⃣ Deploy!
- Click "Create Web Service"
- Wait 5-10 minutes
- Done! ✅

### 7️⃣ Test
```
https://sskin-beauty-clinic.onrender.com/debug_connection.php
https://sskin-beauty-clinic.onrender.com/login.php
```

Login: `admin@edoc.com` / `123`

---

## 📦 Files Sudah Siap:

✅ `connection.php` - Auto-detect PostgreSQL  
✅ `edoc_postgresql.sql` - Database schema  
✅ `render.yaml` - Auto deploy config  
✅ `Procfile` - Start command  
✅ `debug_connection.php` - Troubleshooting tool  

**Tinggal deploy!** 🚀

---

## ⚡ Keuntungan Render:

- ✅ **Free tier** untuk web app (750 jam/bulan)
- ✅ **PostgreSQL gratis** 90 hari
- ✅ **Auto SSL/HTTPS**
- ✅ **Deploy dari GitHub** (auto-deploy on push)
- ✅ **Region Singapore** tersedia (latency rendah)
- ✅ **No credit card** untuk free tier

---

## 📖 Dokumentasi Lengkap:

Lihat: [RENDER_DEPLOYMENT.md](RENDER_DEPLOYMENT.md)
