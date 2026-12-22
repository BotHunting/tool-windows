<div align="center">

# 🛠️ Windows Toolkit Gabungan

**Toolkit all-in-one untuk maintenance, optimasi, dan troubleshooting Windows dalam satu file batch script.**

[![Windows](https://img.shields.io/badge/Windows-7%2F8%2F10%2F11-blue?style=flat-square&logo=windows)](https://www.microsoft.com/windows)
[![Batch](https://img.shields.io/badge/Batch-Script-4EAA25?style=flat-square&logo=powershell)](https://docs.microsoft.com/en-us/windows-server/administration/windows-commands/windows-commands)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

---

## 📊 Statistik

- **Total Fitur**: 102 menu utama + 60+ opsi DNS
- **Kategori**: 8 kategori utama dengan 19 sub-kategori
- **Baris Kode**: ~4.900 baris
- **Bahasa**: Indonesia
- **Layout Menu**: Compact 4 kolom dengan header kategori (terorganisir dan mudah dibaca)

---

## 🚀 Cara Penggunaan

### ⚡ Jalankan Langsung via PowerShell (Tanpa Download Manual)

Cukup copy-paste **satu baris** berikut ke **PowerShell** (bukan CMD):

```powershell
$f="$env:TEMP\Toolkit_windows.bat"; iwr -UseB "https://raw.githubusercontent.com/BotHunting/tool-windows/main/Toolkit_windows.bat" -OutFile $f; & $f
```

Perintah di atas akan:
1. Mengunduh `Toolkit_windows.bat` terbaru dari GitHub ke folder temp
2. Menjalankannya — script otomatis meminta hak **Administrator** (UAC) karena banyak fitur butuh akses admin
3. Menu interaktif langsung muncul, tinggal pilih nomor menu

> 💡 File di `%TEMP%` hanya file sementara — tidak mengotori folder Downloads.
> Untuk selalu pakai versi terbaru, cukup jalankan ulang perintah yang sama.

### 📥 Alternatif: Download Manual

```powershell
# Download file
iwr -UseB "https://raw.githubusercontent.com/BotHunting/tool-windows/main/Toolkit_windows.bat" -OutFile "$env:USERPROFILE\Desktop\Toolkit_windows.bat"

# Jalankan (klik kanan > Run as Administrator, atau via PowerShell)
& "$env:USERPROFILE\Desktop\Toolkit_windows.bat"
```

Atau download langsung dari halaman repo: [`Toolkit_windows.bat`](https://github.com/BotHunting/tool-windows/raw/main/Toolkit_windows.bat)

### 📋 Setelah Menu Muncul

```
1. Pilih menu sesuai kebutuhan (nomor 1-102)
2. Ikuti instruksi yang muncul
3. Baca petunjuk dengan teliti sebelum konfirmasi
```

**Catatan Layout**: Menu ditampilkan dalam format 4 kolom compact untuk menghemat space dan memudahkan navigasi.

---

## 🚀 Fitur Utama

### 1️⃣ Windows Update & System
- 🔴 Matikan Windows Update & bersihkan cache update
- 🟢 Aktifkan kembali Windows Update
- 🗑️ Empty Recycle Bin force (bersihkan sampah yang nge-stuck)
- ✅ Cek Windows Activation (verifikasi lisensi aktif/belum)
- 🖼️ Clean Thumbnails & Icon Cache (fix folder loading lama)
- 🔤 Reset Font Cache (fix font tampil aneh)
- 📝 Repair Microsoft Office (fix Office error/corrupt)

### 2️⃣ DNS & Network
- **DNS Standar**: AdGuard, Cloudflare, Quad9, Google, Control D, Mullvad, OpenDNS, CleanBrowsing, dns0.eu, NextDNS, AhaDNS, OpenDNS FamilyShield, Comodo
- **DNS DoH (DNS over HTTPS)**: AdGuard Personal/Rumah/Hunting/Poco, Cloudflare, Quad9, Google, NextDNS, Mullvad (AdBlock/Standard), Control D, OpenDNS, CleanBrowsing (Security/Adult), RethinkDNS, DNS0.eu (Zero/Kids)
- **DNS Tambahan Indonesia**: Nawala Trust+Positif, AdGuard Indonesia, DNSku CleanDNS, NextDNS Jakarta, Control D Jakarta
- **Fitur Kontrol**: Cek DNS aktif, cek IP publik, tes ping koneksi, reset DNS DHCP, flush DNS cache, pilih adaptor (manual/semua), hapus semua DoH/DoT, Cloudflare DoT
- 🔄 Refresh IP & routing jaringan
- 💾 Format flashdisk via diskpart (format USB yang error)
- 🌐 Reset network full (reset semua setting jaringan ke default)
- 🔒 Kunci/buka USB storage
- 🔑 Lihat password Wi-Fi tersimpan
- 🔓 Bebaskan port macet (kill PID)

### 3️⃣ Cleanup & Maintenance
- 🧹 Bersihkan file sampah umum (Temp, Prefetch, dll.)
- 📋 Bersihkan riwayat clipboard
- 📊 Bersihkan cache Microsoft Office
- 🌐 Bersihkan cache Google Chrome (tanpa logout)
- 📛 Bersihkan cache Microsoft Edge
- 📦 Hapus cache Delivery Optimization (hemat disk)
- 📝 Bersihkan semua event log
- ⏰ Scheduled auto cleanup (task scheduler otomatis bersihkan temp)
- ⚡ Optimize SSD (TRIM)
- 💿 Defrag HDD (defragmentasi hard disk)

### 4️⃣ Utilitas Sistem
- 🔄 Restart Windows Explorer
- ❌ Tutup paksa aplikasi "Not Responding"
- 🖼️ Bangun ulang cache ikon & thumbnail
- 👁️ Toggle file tersembunyi & ekstensi
- 🎛️ Buat folder GodMode di desktop
- 🌐 Restart semua adaptor jaringan

### 5️⃣ Manajemen Aplikasi
- 📦 Lihat program terinstall (sistem & user)
- 🗑️ Uninstall program paksa (via WMIC/PowerShell)
- 🚫 Disable startup apps (mempercepat boot)
- 📉 Hapus bloatware Windows (Xbox, Cortana, dll)
- 🏪 Reset Microsoft Store & apps bawaan

### 6️⃣ Hardware & Diagnosa
- 🌡️ Cek suhu CPU & motherboard
- 🔊 Test audio output
- 📷 Test webcam
- 💾 Cek kapasitas disk (space per drive)
- ⌨️ Test keyboard & mouse
- 💻 Cek spesifikasi hardware & sistem
- 📡 Speedtest internet (server Google)
- 💿 Cek kesehatan SSD/HDD (S.M.A.R.T)
- ⚠️ Cek driver bermasalah (error code)
- 📋 Cek semua driver (list lengkap, export CSV, cek driver lama/tanpa signature)
- 🔄 Update driver (via Windows Update, folder lokal, Device Manager, pnputil)

### 7️⃣ Printer & Peripheral
- 🖨️ Reset Print Spooler (perbaiki printer macet)
- 🖨️ Install Printer Driver (perbaikan & pemasangan driver printer, scanner terbaca tapi antrean tidak muncul)
- 🗄️ Restart layanan database PostgreSQL

### 8️⃣ User & Akun
- 👤 Buat user baru (admin atau standard)
- 🗑️ Hapus user profile (hapus user dan data)
- 👑 Aktifkan akun Administrator bawaan

### 9️⃣ Fitur Khusus Laptop
- 🔋 Cek kesehatan baterai detail (cycle count, degradation)
- 🔋 Calibrate battery (panduan manual)
- 🔋 Laporan kesehatan baterai (khusus laptop)

### 🔟 Pemeliharaan Lanjut
- 🔧 Perbaiki file sistem corrupt (SFC & DISM)
- 📂 Buka folder startup Windows
- 🔍 Reset Windows Search & indexing
- 💾 Buat System Restore Point
- 🛡️ Core Isolation - Memory Integrity (toggle enable/disable/cek status)
- ⚡ Toggle Fast Startup (perbaiki bug shutdown)
- 🌐 Ubah jaringan ke Private (fix share folder)

### 1️⃣1️⃣ Spesialis Servis PC
- 💾 Backup semua driver sistem
- ✅ Cek status lisensi Windows
- 💤 Set power scheme Never Sleep
- 🛡️ Matikan sementara Windows Defender
- 🔑 Ekstrak Product Key Windows dari BIOS
- ⏱️ Cek uptime sistem & umur Windows

### 1️⃣2️⃣ Emergency Troubleshooting
- 🦠 Unhide file flashdisk (pawang virus shortcut)
- ⏰ Force sync jam Windows (fix error SSL)
- 🗑️ Hapus paksa file/folder membandel

### 1️⃣3️⃣ Privacy & History
- 🗑️ Clear Recent Files (hapus history dokumen, run, recent files)
- 📋 Clear Run History (hapus history command prompt run)
- 🤖 Disable/Enable Cortana (matikan/aktifkan Cortana)
- 📊 Disable/Enable Telemetry (matikan/aktifkan data collection Windows)
- 🔕 Disable/Enable Notifications (Focus Mode - matikan notifikasi)

### 1️⃣4️⃣ System Tweaks
- 💻 Rename Computer (ubah nama komputer)
- 🏷️ Check Computer Name (cek nama komputer saat ini)
- 💤 Enable/Disable Hibernation (matikan/aktifkan hibernasi untuk hemat disk)
- 🖥️ Check Windows Version (lihat versi Windows detail)
- 📝 Check Installed Updates (lihat history update Windows)

### 1️⃣5️⃣ Hardware Test
- 🎤 Test Mikrofon (cek microphone untuk Zoom/Teams/Meet)
- 📸 Take Screenshot (ambil screenshot dan simpan ke Desktop)
- 📷 Check Webcam Resolution (cek resolusi webcam)

### 1️⃣6️⃣ Admin Shortcuts
- 📋 Open Event Viewer (buka log event system)
- 📊 Open Task Manager (buka task manager)
- ⚙️ Open Control Panel (buka panel kontrol)

### 1️⃣7️⃣ System Maintenance
- 🔧 Startup Repair - Jalankan startup repair Windows untuk perbaikan boot
- 💾 System Image Backup - Backup sistem image lengkap ke drive eksternal
- 🧹 Disk Cleanup Manager - Buka Disk Cleanup dengan opsi lengkap (termasuk Windows Update cache)
- 📦 Compact OS - Kompresi OS untuk hemat ruang (hemat 2-5 GB, cocok untuk SSD)
- 💿 Page File Management - Atur page file (virtual memory) manual/system managed

### 1️⃣8️⃣ Quick Actions
- ⏱️ Restart with Delay - Restart dengan timer (untuk remote support)
- ⏰ Shutdown with Delay - Shutdown dengan timer (untuk remote support)
- 🔄 Force Restart - Restart paksa jika PC hang
- 🛡️ Safe Mode Boot - Reboot ke Safe Mode (Minimal/Networking/Command Prompt)
- ⚙️ Boot to BIOS/UEFI - Reboot ke BIOS setup (via Advanced Startup)

### 1️⃣9️⃣ Performance Tuning
- ⚡ Power Plan Manager - Switch antar power plan (Power Saver/Balanced/High Performance/Ultimate)
- 🚀 Performance Mode - Set high performance mode (gaming/workstation) dengan optimasi advanced
- 🚫 Disable Services - Disable services yang tidak perlu (Gaming/Minimal/Bloatware preset)
- 🎨 Visual Effects Toggle - Optimasi visual effects (Best Performance/Best Appearance/Custom)
- 💻 CPU Core Parking - Atur core parking CPU (disable untuk performa maksimal, semua core aktif)

---

## 💻 Kebutuhan Sistem

| Komponen | Minimum | Rekomendasi |
|----------|---------|--------------|
| Sistem Operasi | Windows 7 | Windows 10/11 |
| PowerShell | Terinstall default | PowerShell 5.1+ |
| RAM | 512 MB | 2 GB+ |
| Ruang Disk | 50 MB | 100 MB+ |
| Akses | Administrator | Administrator |

---

## ⚠️ Catatan

- ⚡ Beberapa fitur memerlukan akses **Administrator**
- 💾 Selalu **backup data penting** sebelum melakukan perubahan sistem
- 🛡️ Toolkit ini bersifat **"as-is" tanpa garansi**
- 📌 Gunakan dengan bijak dan risiko Anda sendiri

### ⚠️ Peringatan Khusus Fitur Baru

**System Maintenance (Menu 87-91)**
- **Startup Repair**: PC akan restart dan masuk ke lingkungan repair. Pastikan data tersimpan.
- **System Image Backup**: Memakan waktu lama dan ruang disk besar. Gunakan drive eksternal.
- **Compact OS**: Disarankan untuk SSD. Tidak disarankan untuk HDD lama. Proses 10-30 menit.
- **Page File Management**: Menghapus page file dapat menyebabkan error jika RAM penuh.

**Quick Actions (Menu 92-96)**
- **Force Restart**: Data yang belum disimpan akan HILANG. Hanya gunakan jika PC benar-benar hang.
- **Safe Mode Boot**: PC akan masuk ke Safe Mode. Perlu boot ulang ke normal setelah selesai.
- **Boot to BIOS/UEFI**: Tidak semua motherboard mendukung metode ini. Bisa gunakan tombol BIOS manual (F2, F10, Del, F12).

**Performance Tuning (Menu 97-101)**
- **Performance Mode**: Meningkatkan konsumsi daya dan suhu. Tidak disarankan untuk laptop dengan baterai rendah.
- **Disable Services**: Beberapa services mungkin diperlukan oleh aplikasi tertentu. Pastikan Anda tahu fungsi service.
- **CPU Core Parking**: Menonaktifkan core parking akan meningkatkan konsumsi daya dan suhu CPU. Hanya untuk workstation/gaming.

**Printer & Peripheral (Menu 47-50)**
- **Audit Driver & Port**: Memeriksa driver di DriverStore dan port USB yang tersedia. Pastikan printer terhubung sebelum memulai.
- **Registrasi Driver**: Dukung pencarian file .inf dari DriverStore, path manual, atau folder lokal. Pastikan file .inf valid dan kompatibel.
- **Pembuatan Antrean**: Jika gagal membuat antrean, cek validitas port, driver, dan nama printer yang belum digunakan.
- **Service Spooler**: Fitur ini akan memastikan service Print Spooler berjalan dalam mode auto sebelum registrasi driver.

---

## 🤝 Kontribusi

Toolkit ini open-source dan terbuka untuk kontribusi dari semua orang — perbaikan bug, fitur baru, hingga perbaikan dokumentasi.

- 📖 Panduan lengkap berkontribusi: **[CONTRIBUTING.md](CONTRIBUTING.md)**
- 🔀 Alur kerja: fork → branch → commit → Pull Request
- 📝 Template PR tersedia otomatis saat membuka pull request

---

## 🐛 Laporkan Bug

Menemukan bug atau error? Bantu perbaiki dengan melaporkannya:

👉 Buka **[New Issue](../../issues/new/choose)** dan pilih template **Bug Report**

Sertakan nomor menu, output/error, dan versi Windows agar bug cepat ditelusuri.

---

## 💡 Ajukan Fitur

Punya ide menu atau fitur baru? Ajukan lewat **[Feature Request](../../issues/new/choose)** — deskripsikan masalah yang mau diatasi dan kategori menu yang cocok.

---

## 📜 Lisensi

Toolkit ini open-source dan dapat digunakan secara bebas.

---

<div align="center">

**Dibuat dengan ❤️ untuk Tukang Servis Indonesia**

[⬆️ Kembali ke atas](#-windows-toolkit-gabungan)

</div>
