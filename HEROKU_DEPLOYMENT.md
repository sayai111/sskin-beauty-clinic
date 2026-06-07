# Heroku Deployment Guide - SSkin Beauty Clinic

## ✅ Files Updated for Heroku + PostgreSQL

### 1. `connection.php` - Auto-detect Database
- ✅ Detects Heroku `DATABASE_URL` (PostgreSQL)
- ✅ Falls back to MySQL for localhost
- ✅ No code changes needed in other files

### 2. `debug_connection.php` - Troubleshooting Tool
- Access: `https://yourapp.herokuapp.com/debug_connection.php`
- Shows connection status, extensions, tables
- **DELETE after testing!**

### 3. `Procfile` - Heroku Configuration
- Tells Heroku to use Apache with PHP

---

## 🚀 Deployment Steps

### Step 1: Commit Changes
```bash
git add .
git commit -m "Add PostgreSQL support for Heroku"
git push heroku main
```

### Step 2: Add PostgreSQL Database (if not done)
```bash
# In Heroku Dashboard or CLI:
heroku addons:create heroku-postgresql:mini
```

### Step 3: Import Database
```bash
# Get database credentials
heroku pg:credentials:url

# Import SQL file
heroku pg:psql < edoc_postgresql.sql
```

**OR via Heroku Dashboard:**
1. Go to Heroku Dashboard → Your App → Resources
2. Click on "Heroku Postgres"
3. Go to "Dataclips" or use external tool like TablePlus/DBeaver
4. Run the content of `edoc_postgresql.sql`

### Step 4: Test Connection
```
Visit: https://yourapp.herokuapp.com/debug_connection.php
```

You should see:
- ✅ DATABASE_URL exists: YES
- ✅ pgsql extension: YES
- ✅ Connection successful
- ✅ Tables listed (admin, appointment, doctor, etc.)

### Step 5: Test Login
```
Visit: https://yourapp.herokuapp.com/login.php
Login with: admin@edoc.com / 123
```

### Step 6: Security Cleanup
```bash
# After everything works, delete debug file:
git rm debug_connection.php
git rm test_connection.php
git rm test_email.php
git commit -m "Remove debug files"
git push heroku main
```

---

## 🔧 Troubleshooting

### Problem: Blank Screen
**Solution:** Check error logs
```bash
heroku logs --tail
```

### Problem: DATABASE_URL not found
**Solution:** Add PostgreSQL addon
```bash
heroku addons:create heroku-postgresql:mini
```

### Problem: Tables not found
**Solution:** Import database
```bash
heroku pg:psql < edoc_postgresql.sql
```

### Problem: Connection failed
**Solution:**
1. Check if PostgreSQL addon is provisioned
2. Check `heroku config` for DATABASE_URL
3. Import database schema

---

## 📋 What Changed:

| File | Status | Description |
|------|--------|-------------|
| `connection.php` | ✅ Updated | Auto-detects PostgreSQL/MySQL |
| `connection_postgresql.php` | ✅ New | Dedicated PostgreSQL connection |
| `debug_connection.php` | ✅ New | Debug tool (delete after testing) |
| `Procfile` | ✅ New | Heroku config |
| `edoc_postgresql.sql` | ✅ Exists | PostgreSQL database schema |

---

## ⚙️ Environment Variables

Heroku automatically sets:
- `DATABASE_URL` - PostgreSQL connection string

No need for separate .env file on Heroku!

---

## 🎯 Quick Checklist

- [ ] Commit and push changes
- [ ] PostgreSQL addon added
- [ ] Database imported (edoc_postgresql.sql)
- [ ] Visit debug_connection.php - all green?
- [ ] Test login - working?
- [ ] Delete debug files
- [ ] Change default passwords

---

**Last Updated:** January 14, 2026
**Status:** Production Ready for Heroku + PostgreSQL ✅
