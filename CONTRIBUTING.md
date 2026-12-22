# 🤝 Kontribusi ke Windows Toolkit

Terima kasih sudah tertarik berkontribusi! Repo ini terbuka untuk semua — dari perbaikan kecil sampai fitur baru.

## Cara Berkontribusi

### 1. Fork & Clone

```powershell
git clone https://github.com/<username-anda>/tool-windows.git
cd tool-windows
```

### 2. Buat Branch

```powershell
git checkout -b fitur/nama-anda
```

### 3. Lakukan Perubahan

- File utama: `Toolkit_windows.bat`
- Ikuti gaya penulisan yang sudah ada (echo banner `===`, label `:RUN_...`, menu `goto MAIN_MENU`)
- Untuk menu baru: tambahkan nomor di blok menu, dispatch `if "%main_opt%"=="N" goto ...`, dan label `:RUN_...`
- **Penting**: variabel yang diinput di dalam blok `if (...) (` WAJIB pakai `!var!` (delayed expansion), bukan `%var%` — `%var%` akan selalu kosong/stale di dalam blok

### 4. Commit & Pull Request

```powershell
git add Toolkit_windows.bat
git commit -m "Tambah fitur: deskripsi singkat"
git push origin fitur/nama-anda
```

Lalu buka **Pull Request** di GitHub. Jelaskan:
- Apa yang diubah dan kenapa
- Nomor menu yang terkait (jika menambah menu)
- Sudah dites di Windows versi apa

## Aturan Main

- ✅ Perbaikan bug, typo, dan fitur baru sangat welcome
- ✅ Update README jika menambah/mengubah menu
- ❌ Jangan commit file pribadi, kredensial, atau data sensitif
- ❌ Hindari mengubah nomor menu yang sudah ada (bisa merusak kebiasaan user)
- ⚠️ Fitur yang mengubah registry/system sebaiknya ada konfirmasi `Y/N`

## Pelaporan Bug

Laporkan bug lewat [Issues](../../issues) — gunakan template **Bug Report** yang tersedia. Sertakan:

- Nomor menu yang dipilih
- Output/error yang muncul
- Versi Windows (`winver`)
- Apakah dijalankan sebagai Administrator

## Butuh Bantuan?

Buka [Discussion](../../discussions) atau Issue dengan label `question`.
