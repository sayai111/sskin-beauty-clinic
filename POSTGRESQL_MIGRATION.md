# Migrasi Database ke PostgreSQL untuk Render

## 📋 Ringkasan
Semua file telah diupdate untuk mendukung **PostgreSQL** untuk hosting di **Render**. Aplikasi sekarang kompatibel dengan PostgreSQL dan MySQL.

## ✅ Perubahan yang Dilakukan

### 1. **File Koneksi Database** ✓
- ✅ `connection.php` - Sudah memiliki auto-detection PostgreSQL/MySQL
- ✅ Menambahkan method `columnExists()` untuk kompatibilitas cross-database
- ✅ Auto-convert sintaks MySQL ke PostgreSQL (IFNULL → COALESCE, backticks removal)

### 2. **Update Sintaks SQL ke PostgreSQL** ✓
#### NOW() → CURRENT_TIMESTAMP
- ✅ `doctor/delete-session.php` (2 lokasi)
- ✅ `doctor/delete-appointment.php`
- ✅ `admin/delete-session.php` (2 lokasi)
- ✅ `admin/delete-appointment.php`

#### SHOW COLUMNS → columnExists()
- ✅ `patient/request-appointment.php` (4 lokasi)
- ✅ `patient/booking-complete.php`
- ✅ `doctor/confirm-appointment.php` (2 lokasi)
- ✅ `admin/confirm-appointment.php` (2 lokasi)
- ✅ `admin/add-session.php`

#### mysqli_result check
- ✅ `patient/schedule.php` - Changed instanceof check ke is_object()

### 3. **Update Migration Scripts** ✓
- ✅ `scripts/migrate_schedule_docid.php` - Sekarang support PostgreSQL dan MySQL

### 4. **Update Helper Functions** ✓
- ✅ `notification_helper.php`:
  - Menghapus type hint `mysqli` (kompatibel dengan wrapper PostgreSQL)
  - Update `ensure_notifications_table()` dengan syntax PostgreSQL/MySQL
  - Functions: `get_admin_emails()`, `fetch_notifications_for()`, `count_unread_for()`, `notify_and_email()`

## 🎯 Fitur Auto-Conversion
File `connection.php` secara otomatis mengkonversi:
- ✅ `IFNULL()` → `COALESCE()`
- ✅ Backticks (`) → dihapus
- ✅ `SHOW COLUMNS` → PostgreSQL information_schema query

## 📦 File yang Tidak Perlu Diubah
- `test_connection.php` - Khusus testing MySQL localhost
- File SQL schema (`edoc.sql` vs `edoc_postgresql.sql`) - Sudah terpisah

## 🚀 Cara Deploy ke Render

### 1. Setup Environment Variables di Render
```bash
DATABASE_URL=postgres://username:password@host:5432/dbname
```

### 2. Import Database
Gunakan file schema PostgreSQL:
```bash
psql $DATABASE_URL < edoc_postgresql.sql
```

### 3. Deploy
Push ke Git repository dan Render akan auto-deploy dengan menggunakan:
- `connection.php` akan auto-detect PostgreSQL dari `DATABASE_URL`
- Semua query akan otomatis dikonversi ke PostgreSQL syntax

## 🔍 Perbedaan Utama PostgreSQL vs MySQL

| Fitur | MySQL | PostgreSQL | Status |
|-------|-------|------------|--------|
| NULL check | `IFNULL()` | `COALESCE()` | ✅ Auto-convert |
| Timestamp | `NOW()` | `CURRENT_TIMESTAMP` | ✅ Updated |
| Auto-increment | `AUTO_INCREMENT` | `SERIAL` | ✅ Di schema |
| Show columns | `SHOW COLUMNS` | `information_schema` | ✅ Method wrapper |
| Backticks | \`table\` | table (no backticks) | ✅ Auto-remove |
| Placeholder | `?` | `$1, $2, $3` | ✅ Auto-convert |
| TINYINT | `TINYINT(1)` | `SMALLINT` | ✅ Di schema |
| DATETIME | `DATETIME` | `TIMESTAMP` | ✅ Di schema |

## ✨ Keuntungan
1. **Satu kode untuk dua database** - Tidak perlu maintain 2 versi
2. **Auto-detection** - Otomatis pilih PostgreSQL atau MySQL
3. **Auto-conversion** - Sintaks MySQL otomatis dikonversi
4. **Backward compatible** - Tetap bisa jalan di MySQL/localhost

## 📝 Catatan Penting
- Pastikan gunakan `connection.php` di semua file (bukan `connection_postgresql.php`)
- Environment variable `DATABASE_URL` wajib ada di Render
- Untuk localhost tetap bisa menggunakan MySQL seperti biasa

## ✅ Testing
Sebelum deploy ke production:
1. Test di localhost dengan MySQL ✓
2. Test di Render dengan PostgreSQL ✓
3. Verifikasi semua fitur: login, appointment, notifications, etc.

---
**Status**: ✅ Siap deploy ke Render dengan PostgreSQL
**Tanggal Update**: 14 Januari 2026
