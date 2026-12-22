<div align="center">

# 🛠️ Windows Toolkit Gabungan

**Toolkit all-in-one untuk maintenance, optimasi, dan troubleshooting Windows — 102 menu dalam satu file `.bat`.**

[![Windows](https://img.shields.io/badge/Windows-7%2F8%2F10%2F11-0078D4?style=flat-square&logo=windows&logoColor=white)](https://www.microsoft.com/windows)
[![PowerShell](https://img.shields.io/badge/Jalankan_via-PowerShell_One--Liner-5391FE?style=flat-square&logo=powershell&logoColor=white)](README.md#-cara-penggunaan)
[![Menu](https://img.shields.io/badge/Menu-127%20%2B%2060%2B_DNS-orange?style=flat-square)]()
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)
[![Issues](https://img.shields.io/badge/Bug-Report_Welcome-red?style=flat-square)](../../issues)

**[⚡ Jalankan Langsung](#-cara-penggunaan) · [📥 Download](#-cara-penggunaan) · [🐛 Laporkan Bug](../../issues) · [🤝 Kontribusi](CONTRIBUTING.md)**

</div>

---

## 📑 Daftar Isi

- [🚀 Cara Penggunaan](#-cara-penggunaan)
- [✨ Fitur Utama](#-fitur-utama)
- [💻 Kebutuhan Sistem](#-kebutuhan-sistem)
- [⚠️ Catatan & Peringatan](#-catatan--peringatan)
- [🤝 Kontribusi](#-kontribusi)
- [📜 Lisensi](#-lisensi)

---

## 🚀 Cara Penggunaan

### ⚡ Jalankan Langsung via PowerShell

Copy-paste **satu baris** ini ke **PowerShell** — tanpa download manual:

```powershell
$f="$env:TEMP\Toolkit_windows.bat"; iwr -UseB "https://raw.githubusercontent.com/BotHunting/tool-windows/main/Toolkit_windows.bat" -OutFile $f; & $f
```

Perintah akan mengunduh versi terbaru ke `%TEMP%` lalu menjalankannya — script otomatis minta hak **Administrator** (UAC). File temp tidak mengotori Downloads; jalankan ulang perintah yang sama untuk update.

<details>
<summary>📥 Alternatif: Download Manual</summary>

```powershell
# Download ke Desktop
iwr -UseB "https://raw.githubusercontent.com/BotHunting/tool-windows/main/Toolkit_windows.bat" -OutFile "$env:USERPROFILE\Desktop\Toolkit_windows.bat"

# Jalankan
& "$env:USERPROFILE\Desktop\Toolkit_windows.bat"
```

Atau klik [`Toolkit_windows.bat`](https://github.com/BotHunting/tool-windows/raw/main/Toolkit_windows.bat) untuk download langsung.

</details>

<details>
<summary>📋 Setelah Menu Muncul</summary>

```
1. Pilih menu sesuai kebutuhan (nomor 1-127)
2. Ikuti instruksi yang muncul
3. Baca petunjuk dengan teliti sebelum konfirmasi
```

Menu ditampilkan 4 kolom compact dengan header kategori.

</details>

---

## ✨ Fitur Utama

<details open>
<summary><b>🖥️ Windows Update & System</b></summary>

| Fitur | Fungsi |
|-------|--------|
| Matikan / Aktifkan Windows Update | + bersihkan cache update |
| Empty Recycle Bin | Force clean sampah yang nge-stuck |
| Cek Windows Activation | Verifikasi status lisensi |
| Clean Thumbnails & Icon Cache | Fix folder loading lama |
| Reset Font Cache | Fix font tampil aneh |
| Repair Microsoft Office | Fix Office error/corrupt |

</details>

<details>
<summary><b>🌐 DNS & Network</b> — 60+ profil DNS (standar, DoH, Indonesia)</summary>

**DNS Standar:** AdGuard, Cloudflare, Quad9, Google, Control D, Mullvad, OpenDNS, CleanBrowsing, dns0.eu, NextDNS, AhaDNS, OpenDNS FamilyShield, Comodo

**DNS DoH:** AdGuard (Personal/Rumah/Hunting/Poco), Cloudflare, Quad9, Google, NextDNS, Mullvad, Control D, OpenDNS, CleanBrowsing, RethinkDNS, DNS0.eu

**DNS Indonesia:** Nawala Trust+Positif, AdGuard Indonesia, DNSku CleanDNS, NextDNS Jakarta, Control D Jakarta

**Utilitas jaringan:** Refresh IP & routing, format flashdisk via diskpart, reset network full, kunci/buka USB storage, lihat password Wi-Fi, bebaskan port macet (kill PID), cek DNS/IP publik/ping, reset DNS DHCP, flush cache, pilih adaptor, hapus DoH/DoT

</details>

<details>
<summary><b>🧹 Cleanup & Maintenance</b></summary>

Bersihkan file sampah (Temp, Prefetch), riwayat clipboard, cache Office/Chrome/Edge, cache Delivery Optimization, semua event log, scheduled auto cleanup, Optimize SSD (TRIM), defrag HDD

</details>

<details>
<summary><b>⚙️ Utilitas Sistem</b></summary>

Restart Explorer, tutup paksa aplikasi "Not Responding", rebuild icon/thumbnail cache, toggle file tersembunyi & ekstensi, buat folder GodMode, restart semua adaptor jaringan

</details>

<details>
<summary><b>📦 Manajemen Aplikasi</b></summary>

Lihat program terinstall (sistem, 32-bit & user), uninstall paksa, disable startup apps, hapus bloatware Windows, reset Microsoft Store & apps bawaan

</details>

<details>
<summary><b>🔧 Hardware & Diagnosa</b></summary>

Cek suhu CPU/motherboard, test audio/webcam/keyboard/mouse, kapasitas disk, spesifikasi sistem, speedtest internet, cek S.M.A.R.T SSD/HDD, cek driver bermasalah, list semua driver (export CSV), update driver (Windows Update/folder lokal/Device Manager/pnputil)

</details>

<details>
<summary><b>🖨️ Printer, 🔋 Laptop & 👤 User</b></summary>

- **Printer:** Reset Print Spooler, install driver printer lengkap (audit → registrasi .inf → buat antrean → tes cetak), restart layanan PostgreSQL
- **Laptop:** Cek kesehatan baterai detail (cycle count, degradation), panduan kalibrasi, laporan baterai
- **User:** Buat/hapus user & profile, aktifkan akun Administrator bawaan

</details>

<details>
<summary><b>🛡️ Maintenance, ⚡ Quick Actions & 🚀 Performance</b></summary>

**Maintenance (87-91):** Startup Repair, System Image Backup, Disk Cleanup Manager, Compact OS (hemat 2-5 GB), Page File Management

**Quick Actions (92-96):** Restart/Shutdown with Delay, Force Restart, Safe Mode Boot, Boot to BIOS/UEFI

**Performance (97-102):** Power Plan Manager, Performance Mode, Disable Services, Visual Effects Toggle, CPU Core Parking, Restart Database PostgreSQL

</details>

<details>
<summary><b>🧰 Tools Tambahan (103-127)</b> — utilitas harian tukang servis</summary>

| # | Fitur | Fungsi |
|---|-------|--------|
| 103 | Pending Reboot | Cek apakah Windows butuh restart |
| 104 | Ganti Product Key | Input & aktivasi product key baru |
| 105 | Reset Proxy | Reset proxy WinHTTP + browser |
| 106 | Forget Wi-Fi | Hapus profil Wi-Fi tersimpan |
| 107 | Restart Audio | Restart layanan audio (fix no sound) |
| 108 | Reset Bluetooth | Restart service / hapus cache pairing |
| 109 | Port Listen | Lihat port yang sedang listening + proses |
| 110 | Matikan Saran | Disable tips, iklan & saran Windows |
| 111 | Dark Mode | Toggle dark mode on/off |
| 112 | Cek Keamanan HW | Secure Boot, TPM, BitLocker, VBS |
| 113 | Take Ownership | Ambil alih file/folder "Access Denied" |
| 114 | Pointer Precision | Toggle Enhance Pointer Precision |
| 115 | Mem Diagnostic | Jadwalkan Windows Memory Diagnostic |
| 116 | Chkdsk Scan | Online scan bad sector per drive |
| 117 | Minidump | Lihat/hapus file dump BSOD |
| 118 | Restore Points | Lihat/hapus restore point |
| 119 | Windows.old | Hapus sisa upgrade Windows lama |
| 120 | DISM Cleanup | Rampingkan component store WinSxS |
| 121 | Update Pending | Cek update yang belum diinstall |
| 122 | Reset OneDrive | Restart / reset sinkronisasi OneDrive |
| 123 | Toggle Radio | Matikan/nyalakan Wi-Fi & Bluetooth |
| 124 | Cam/Mic Off | Kunci akses kamera & mikrofon global |
| 125 | Firewall Status | Status profil firewall |
| 126 | Clipboard Hist | Toggle clipboard history (Win+V) |
| 127 | Defender Status | Status & umur definisi antivirus |

</details>

<details>
<summary><b>🧩 Fitur Lainnya</b> — Privacy, Tweaks, Test & Shortcuts</summary>

- **Maintenance lanjut:** SFC & DISM repair, folder startup, reset Windows Search, System Restore Point, Core Isolation, Fast Startup, private network
- **Spesialis servis:** Backup driver, cek lisensi, Never Sleep, matikan Defender sementara, product key BIOS, uptime
- **Emergency:** Unhide flashdisk, force sync jam, hapus paksa file/folder
- **Privacy:** Clear recent files/run history, toggle Cortana/Telemetry/Notifications
- **Tweaks:** Rename/cek nama PC, hibernation, versi Windows, installed updates
- **Test:** Mikrofon, screenshot, resolusi webcam
- **Shortcuts:** Event Viewer, Task Manager, Control Panel

</details>

---

## 💻 Kebutuhan Sistem

| Komponen | Minimum | Rekomendasi |
|----------|---------|--------------|
| Sistem Operasi | Windows 7 | Windows 10/11 |
| PowerShell | Default Windows | 5.1+ |
| RAM | 512 MB | 2 GB+ |
| Ruang Disk | 50 MB | 100 MB+ |
| Hak Akses | Administrator | Administrator |

---

## ⚠️ Catatan & Peringatan

> ⚡ Beberapa fitur memerlukan **Administrator** · 💾 Backup data penting sebelum perubahan · 🛡️ "As-is" tanpa garansi — gunakan dengan bijak

<details>
<summary>⚠️ Fitur berisiko tinggi — baca sebelum pakai</summary>

**System Maintenance (87-91)**
- **Startup Repair**: PC restart ke lingkungan repair — simpan semua data
- **System Image Backup**: proses berjam-jam, butuh drive eksternal berkapasitas besar
- **Compact OS**: untuk SSD, bukan HDD lama (10-30 menit)
- **Page File**: menghapus page file bisa error jika RAM penuh

**Quick Actions (92-96)**
- **Force Restart**: data belum tersimpan akan **HILANG** — hanya jika PC hang
- **Safe Mode / Boot to BIOS**: perlu boot ulang normal; BIOS manual via F2/F10/Del/F12

**Performance (97-101)**
- **Performance Mode / Core Parking**: konsumsi daya & suhu naik — untuk workstation/gaming
- **Disable Services**: pastikan tahu fungsi service sebelum disable

**Printer (47-50)**
- Pastikan printer terhubung & file `.inf` valid/kompatibel sebelum install driver

</details>

---

## 🤝 Kontribusi

Open-source — perbaikan bug, fitur baru, dan dokumentasi semua welcome.

- 📖 Panduan: **[CONTRIBUTING.md](CONTRIBUTING.md)** — fork → branch → PR
- 📝 Template PR & issue tersedia otomatis
- 🐛 **[Laporkan Bug](../../issues/new/choose)** · 💡 **[Ajukan Fitur](../../issues/new/choose)**

---

## 📜 Lisensi

MIT License — bebas digunakan. Lihat [LICENSE](LICENSE).

---

<div align="center">

**Dibuat dengan ❤️ untuk Tukang Servis Indonesia**

[⬆️ Kembali ke atas](#-windows-toolkit-gabungan)

</div>
