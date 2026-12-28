# wisata-bukit-pamoroan

Website promosi & booking destinasi wisata Bukit Pamoroan (Majalengka) dengan tema Neo Brutalism.
Dibangun dengan PHP (PDO), database Supabase PostgreSQL, dan di-deploy ke Vercel.

## Fitur
- Landing page promosi (paket wisata, galeri, video)
- Form booking online (`proses_simpan.php`)
- E-tiket dengan QR Code (`tiket.php`)
- Panel admin: login, CRUD booking, check-in manual, dan scanner QR (`admin.php`)

## Struktur
- `api/` — semua endpoint PHP (`index.php`, `admin.php`, `proses_simpan.php`, `tiket.php`, `koneksi.php`) dijalankan sebagai Vercel Serverless Function dengan runtime `vercel-php`.
- `media/` — aset gambar & video statis.
- `supabase/schema.sql` — skema database PostgreSQL (tabel `pemesanan`, `admin_users`) beserta akun admin default.
- `vercel.json` — konfigurasi runtime PHP dan rewrite URL (`/`, `/index.php`, `/admin.php`, `/proses_simpan.php`, `/tiket.php`).
- `database.sql` — skema lama MySQL (tidak dipakai lagi).

## Environment Variables (Vercel)
| Nama | Nilai |
| --- | --- |
| `DATABASE_URL` | Connection string Supabase pooler, contoh: `postgresql://postgres.<ref>:<password>@aws-1-<region>.pooler.supabase.com:5432/postgres` |

Alternatif: isi `SUPABASE_DB_HOST`, `SUPABASE_DB_PORT`, `SUPABASE_DB_NAME`, `SUPABASE_DB_USER`, `SUPABASE_DB_PASSWORD`.
Gunakan connection pooler Supabase (bukan host `db.<ref>.supabase.co` yang hanya IPv6) agar dapat diakses dari Vercel.

## Menjalankan Database
Jalankan isi `supabase/schema.sql` di Supabase SQL Editor, atau melalui `psql`:
```sh
psql "postgresql://..." -f supabase/schema.sql
```

## Akun Admin Default
- Username: `admin`
- Password: `admin123` (segera ganti untuk penggunaan nyata)

## Deploy
```sh
vercel --prod
```
