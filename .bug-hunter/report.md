# Bug Hunter Report â€” Toolkit_windows.bat

Target: `Toolkit_windows.bat` (single-file batch toolkit, ~4.870 baris, 101 menu + sub-menu DNS/Core Isolation)
Mode: scan + fix (user-authorized). Execution: local-sequential (Hunterâ†’Skepticâ†’Referee inline).

## Confirmed & Fixed (REAL_BUG)

| # | Severity | Area | Bug | Fix |
|---|----------|------|-----|-----|
| 1 | High | Main menu | Penomoran PRIVACY [69]â€“[84] bentrok dengan dispatch [71]â€“[86]; semua fitur privacy salah jalan, Event Viewer/TaskMgr/ControlPanel tak terjangkau | Renumber menu ke [71]â€“[86] |
| 2 | High | Performance Mode | GUID Balanced salah (`...-9a85-a6e23a8c635c`) | Diganti GUID resmi `381b4222-f694-41f0-9685-ff5bb260df2e` |
| 3 | High | Reset Store | `Get-AppXPackage \| Foreach {}` bukan cmdlet â†’ re-register selalu gagal | `ForEach-Object` |
| 4 | High | Test Webcam (x2) | URI `microsoft.windowscamera:` salah | `microsoft.windows.camera:` |
| 5 | Medium | Test Mikrofon | Membuka `mspaint:` (Paint), bukan Voice Recorder | Buka Sound Recorder via AppsFolder |
| 6 | High | Format USB | `select disk <huruf>` invalid di diskpart; input `E:` â†’ `E::\`; tanpa `select partition` | Resolve hurufâ†’nomor disk via Get-Partition, normalize huruf, tambah `select partition 1` + `assign letter=` |
| 7 | Medium | Unhide Flashdisk | Input `E:` â†’ `E::\*.*` | Normalisasi huruf drive |
| 8 | High | System Image Backup | Opsi [2] hardcode `-backupTarget:D:` padahal klaim C: â†’ selalu gagal; drive tidak dinormalisasi | Opsi [2] prompt drive target + tolak C: |
| 9 | Medium | Page File | Input drive tidak dinormalisasi â†’ `wmic where name=` selalu meleset | Normalisasi ke format `X:` |
| 10 | Medium | Uninstall Paksa | `%%app_name%%` â†’ literal `%app_name%`, LIKE tak pernah cocok | `%%%app_name%%%` |
| 11 | Low | Screenshot | `%date:~-0,2%` substring aneh & locale-dependent | Timestamp via PowerShell |
| 12 | Medium | Toggle Hibernation | `powercfg /hibernate` tanpa argumen â†’ status salah | Query `HibernateEnabled` di registry |
| 13 | Low | Power Plan Manager | Regex parsing `powercfg -list` tak pernah cocok â†’ daftar kosong | Pakai output `powercfg -list` langsung |
| 14 | Low | Disable Startup Apps | `reg add` stray membuat value palsu sebelum delete | Dihapus |

## Dismissed (NOT_A_BUG, diverifikasi Skeptic)

- `for /f skip=3` pada `netsh interface show interface` â€” diuji langsung di cmd; baris header pemisah tak menghasilkan token, semua adaptor tetap terambil.
- `schtasks /tr` dengan `\"` â€” sintaks escaping yang benar untuk schtasks.
- DNS ALL_INTERFACE_DISPATCH â€” guard baris 234 sudah mengecualikan opsi non-adaptor dengan benar.
- `call :SET_DNS_PROFILE` + `goto DNS_MENU` di dalam subroutine â€” label global, bekerja.

## Manual review (tidak diubah, catatan)

- Beberapa fitur memakai `wmic` (deprecated/dihapus di Windows 11 24H2+): Uninstall, Page File, Computer Name, Installed Updates â€” akan gagal di build terbaru; migrasi ke PowerShell/CIM disarankan terpisah.
- RUN_REPAIR_OFFICE mengasumsikan path `Office16` dan `excel.exe /repair` â€” tidak andal untuk Click-to-Run modern.
- RUN_CHECK_ALL_DRIVERS opsi [3] "unsigned driver" hanya heuristik tanggal/versi, bukan deteksi signature nyata.
- RUN_CLEAR_RECENT_FILES `reg delete ...\Office\*\User MRU` â€” wildcard tak didukung reg.exe; perlu enumerasi subkey.
- RUN_ENABLE_CORE_ISOLATION hanya set registry `Enabled`; Memory Integrity juga butuh `hypervisorlaunchtype` â€” efek bisa tidak langsung.
- RUN_SCHEDULED_CLEANUP membuat task mingguan SYSTEM â€” wajar, tapi perintah di dalam `/tr` belum diuji runtime.
- RUN_BOOT_TO_BIOS opsi [1] dan [2] menjalankan perintah identik.

## Coverage

- 4.870 baris dibaca penuh; 101 dispatch menu + DNS_MENU + CORE_ISOLATION_MENU + ALL_INTERFACE_DISPATCH diaudit.
- Tidak ada label duplikat; semua `goto`/`call` resolve (kecuali `:eof` yang valid).
- Verifikasi pasca-edit: label/goto re-scan bersih; blok yang diedit dibaca ulang.

---

# Audit Ronde 2

## Bug terkonfirmasi & diperbaiki (ronde 2)

### Kritis — variabel di dalam blok `( )` dibaca sebagai `%var%`

Cmd mem-parse seluruh blok `if (...) (` sekali saat dieksekusi; `%var%` di dalamnya memakai nilai SEBELUM `set /p` di blok yang sama. Akibatnya banyak menu selalu gagal/terasa "tidak melakukan apa-apa". Diperbaiki dengan mengubah ke `!var!` (delayed expansion sudah aktif global):

- RUN_SYSTEM_IMAGE_BACKUP: `backup_drive`, `backup_drive2` (termasuk normalisasi `:~0,1` dan `-backupTarget:`) — kedua opsi backup SELALU gagal sebelumnya.
- RUN_PAGE_FILE_MANAGER: `pf_drive`, `pf_min`, `pf_max`, `pf_del_drive` — set page file/hapus page file selalu gagal.
- RUN_UPDATE_DRIVERS opsi [2]/[4]: `driver_folder`, `inf_path_manual`, `pnputil_opt` (seluruh sub-menu pnputil mati), `inf_install_path`, `oem_name`.
- RUN_INSTALL_PRINTER_DRIVER: `inf_index`, `inf_path_manual`, `driver_folder`, `printer_port_name`, `selected_port_manual` — alur input di dalam blok tidak pernah terbaca.
- RUN_PERFORMANCE_MODE custom (`custom_opt`), RUN_VISUAL_EFFECTS custom (`custom_visual_opt`), RUN_CPU_CORE_PARKING advanced (`advanced_core_opt`) — sub-menu custom tidak bisa dipilih.

### Logic / validasi

- RUN_CPU_CORE_PARKING: validasi `if !x! LSS 0 if !x! GTR 100` mustahil benar (AND, bukan OR) — nilai invalid lolos ke powercfg. Dipisah jadi dua cek + init check=0.
- RUN_KILL_PORT: tambah validasi numerik port 1-65535 (label RUN_KILL_PORT_INVALID).
- RUN_PAGE_FILE_MANAGER: tambah validasi min/max numerik + min<=max (label RUN_PAGE_FILE_INVALID).
- RUN_RESTART_DELAY / RUN_SHUTDOWN_DELAY: init `*_check=0` sebelum `set /a` agar input non-angka tidak menyebabkan syntax error `if  LSS 1`.

### Fitur rusak / dead code

- RUN_RESTART_DB (restart service PostgreSQL): label ada tapi TIDAK ada di menu/dispatch — ditambahkan sebagai menu [102].
- RUN_REPAIR_OFFICE: `Repair-AppxPackage` cmdlet tidak ada + fallback `excel.exe /repair` salah untuk Click-to-Run. Diganti `OfficeClickToRun.exe scenario=repair`.
- RUN_CLEAR_RECENT_FILES: `reg delete ...\Office\*\User MRU` wildcard tidak didukung reg.exe — sekarang enumerasi subkey via `reg query /k`.
- RUN_ENABLE_UPDATE: tambah hapus `AUOptions` agar Windows Update benar-benar aktif kembali.
- RUN_DISK_CLEANUP_MANAGER opsi [3]: `cleanmgr /dC: /dD: /dE:` hanya menerima satu switch — diganti loop per drive.
- RUN_LIST_INSTALLED_APPS: tambah enumerasi Wow6432Node (program 32-bit sebelumnya tidak tampil).
- RUN_SAFE_MODE_BOOT opsi [3]: `bcdedit /set {default} sos on` bukan elemen valid — dihapus, teks disesuaikan.
- RUN_SCHEDULED_CLEANUP: task SYSTEM memakai `$env:TEMP` (= C:\Windows\Temp, duplikat dengan baris kedua). Diganti `%TEMP%` yang di-expand saat pembuatan task.
- RUN_UPDATE_DRIVERS opsi [2]: fallback `printui /ia` tidak relevan untuk driver non-printer — dihapus, andalkan pnputil.
- RUN_INSTALL_PRINTER_DRIVER: `Add-PrinterPort -PrinterHostAddress 127.0.0.1` membuat port TCP/IP, bukan port lokal USB — parameter dihapus.
- RUN_TOGGLE_FAST_STARTUP: tambah echo konfirmasi status setelah reg add.

## Verifikasi ronde 2

- Scan label/goto: semua target resolve; label tak-terdispatch hanya subroutine `call` yang valid.
- Detektor kustom (check-blocks.ps1, check-blocks2.ps1): 0 sisa `%var%` stale di dalam blok.

---

# Audit Ronde 3 — Fitur Baru (Menu 103-127)

## Ditambahkan (25 fitur)

Pending Reboot, Ganti Product Key, Reset Proxy, Forget Wi-Fi, Restart Audio, Reset Bluetooth, List Listening Ports, Matikan Saran/Iklan, Dark Mode, Cek Keamanan HW (SecureBoot/TPM/BitLocker/VBS), Take Ownership, Pointer Precision, Memory Diagnostic, Chkdsk Scan, Minidump Manager, Restore Point Manager, Clean Windows.old, DISM Cleanup, Pending Updates, Reset OneDrive, Toggle Radio Wi-Fi/BT, Cam/Mic global lock, Firewall Status, Clipboard History, Defender Status.

## Verifikasi

- Label/goto scan: bersih, tanpa duplikat label.
- Detektor %var%-dalam-blok: 0 temuan (semua input di blok pakai !var!).
- Scan kurung-tak-terkutip di echo dalam blok: bersih.
- Runtime test perintah read-only: pending reboot, listening ports, HW security, Defender, firewall, daftar Wi-Fi, deteksi adaptor Wi-Fi, daftar perangkat BT, pending updates (COM), deteksi path OneDrive — semua OK.
- Perbaikan selama implementasi: tampilan TPM diganti ke TpmReady/Enabled/Activated; alur RUN_RESET_BLUETOOTH disederhanakan.
