# ✅ Checklist Deployment PostgreSQL ke Render

## Pre-Deployment
- [x] Update semua file PHP ke sintaks PostgreSQL-compatible
- [x] Test `connection.php` auto-detection
- [x] Update migration scripts
- [x] Update notification helper
- [x] Buat dokumentasi migrasi

## Database Setup
- [ ] Buat PostgreSQL database di Render
- [ ] Catat DATABASE_URL dari Render
- [ ] Import schema `edoc_postgresql.sql`
- [ ] Verifikasi semua tabel terbuat

## Environment Variables
- [ ] Set `DATABASE_URL` di Render
- [ ] Set environment email (jika perlu):
  - `MAIL_HOST`
  - `MAIL_USERNAME`
  - `MAIL_PASSWORD`
  - `MAIL_FROM_ADDRESS`
  - `MAIL_FROM_NAME`

## Deploy ke Render
- [ ] Push code ke GitHub
- [ ] Create Web Service di Render
- [ ] Connect ke GitHub repository
- [ ] Set Build Command: `composer install --no-dev` (jika ada)
- [ ] Set Start Command: kosongkan (PHP static)
- [ ] Deploy!

## Post-Deployment Testing
- [ ] Test halaman login
- [ ] Test registrasi user
- [ ] Test buat appointment
- [ ] Test notifikasi
- [ ] Test email
- [ ] Test semua role (admin, doctor, patient)

## Troubleshooting Common Issues

### Database Connection Error
```
Solution: Cek DATABASE_URL di environment variables
```

### Query Syntax Error
```
Solution: IFNULL sudah auto-convert ke COALESCE di connection.php
Pastikan tidak ada hardcoded MySQL syntax
```

### CREATE TABLE Error
```
Solution: Pastikan gunakan edoc_postgresql.sql, bukan edoc.sql
```

### Email Tidak Terkirim
```
Solution: Set environment variables untuk email (MAIL_*)
Atau gunakan SMTP service seperti Mailtrap, SendGrid
```

## File Penting yang Harus Ada

1. ✅ `connection.php` (dengan PostgreSQL wrapper)
2. ✅ `edoc_postgresql.sql` (schema PostgreSQL)
3. ✅ `composer.json` (untuk PHPMailer)
4. ✅ `.env.example` (template environment variables)
5. ✅ `render.yaml` (optional, untuk auto-config)

## Verifikasi Akhir

```bash
# 1. Cek koneksi database
curl https://your-app.onrender.com/test_connection.php

# 2. Test login
# Buka: https://your-app.onrender.com/login.php

# 3. Cek error logs di Render Dashboard
```

---
**Status**: Siap deploy! 🚀
**Last Updated**: 14 Januari 2026
