# Bug Hunter Report — Toolkit_windows.bat

Target: `Toolkit_windows.bat` (single-file batch toolkit, ~4.870 baris, 101 menu + sub-menu DNS/Core Isolation)
Mode: scan + fix (user-authorized). Execution: local-sequential (Hunter→Skeptic→Referee inline).

## Confirmed & Fixed (REAL_BUG)

| # | Severity | Area | Bug | Fix |
|---|----------|------|-----|-----|
| 1 | High | Main menu | Penomoran PRIVACY [69]–[84] bentrok dengan dispatch [71]–[86]; semua fitur privacy salah jalan, Event Viewer/TaskMgr/ControlPanel tak terjangkau | Renumber menu ke [71]–[86] |
| 2 | High | Performance Mode | GUID Balanced salah (`...-9a85-a6e23a8c635c`) | Diganti GUID resmi `381b4222-f694-41f0-9685-ff5bb260df2e` |
| 3 | High | Reset Store | `Get-AppXPackage \| Foreach {}` bukan cmdlet → re-register selalu gagal | `ForEach-Object` |
| 4 | High | Test Webcam (x2) | URI `microsoft.windowscamera:` salah | `microsoft.windows.camera:` |
| 5 | Medium | Test Mikrofon | Membuka `mspaint:` (Paint), bukan Voice Recorder | Buka Sound Recorder via AppsFolder |
| 6 | High | Format USB | `select disk <huruf>` invalid di diskpart; input `E:` → `E::\`; tanpa `select partition` | Resolve huruf→nomor disk via Get-Partition, normalize huruf, tambah `select partition 1` + `assign letter=` |
| 7 | Medium | Unhide Flashdisk | Input `E:` → `E::\*.*` | Normalisasi huruf drive |
| 8 | High | System Image Backup | Opsi [2] hardcode `-backupTarget:D:` padahal klaim C: → selalu gagal; drive tidak dinormalisasi | Opsi [2] prompt drive target + tolak C: |
| 9 | Medium | Page File | Input drive tidak dinormalisasi → `wmic where name=` selalu meleset | Normalisasi ke format `X:` |
| 10 | Medium | Uninstall Paksa | `%%app_name%%` → literal `%app_name%`, LIKE tak pernah cocok | `%%%app_name%%%` |
| 11 | Low | Screenshot | `%date:~-0,2%` substring aneh & locale-dependent | Timestamp via PowerShell |
| 12 | Medium | Toggle Hibernation | `powercfg /hibernate` tanpa argumen → status salah | Query `HibernateEnabled` di registry |
| 13 | Low | Power Plan Manager | Regex parsing `powercfg -list` tak pernah cocok → daftar kosong | Pakai output `powercfg -list` langsung |
| 14 | Low | Disable Startup Apps | `reg add` stray membuat value palsu sebelum delete | Dihapus |

## Dismissed (NOT_A_BUG, diverifikasi Skeptic)

- `for /f skip=3` pada `netsh interface show interface` — diuji langsung di cmd; baris header pemisah tak menghasilkan token, semua adaptor tetap terambil.
- `schtasks /tr` dengan `\"` — sintaks escaping yang benar untuk schtasks.
- DNS ALL_INTERFACE_DISPATCH — guard baris 234 sudah mengecualikan opsi non-adaptor dengan benar.
- `call :SET_DNS_PROFILE` + `goto DNS_MENU` di dalam subroutine — label global, bekerja.

## Manual review (tidak diubah, catatan)

- Beberapa fitur memakai `wmic` (deprecated/dihapus di Windows 11 24H2+): Uninstall, Page File, Computer Name, Installed Updates — akan gagal di build terbaru; migrasi ke PowerShell/CIM disarankan terpisah.
- RUN_REPAIR_OFFICE mengasumsikan path `Office16` dan `excel.exe /repair` — tidak andal untuk Click-to-Run modern.
- RUN_CHECK_ALL_DRIVERS opsi [3] "unsigned driver" hanya heuristik tanggal/versi, bukan deteksi signature nyata.
- RUN_CLEAR_RECENT_FILES `reg delete ...\Office\*\User MRU` — wildcard tak didukung reg.exe; perlu enumerasi subkey.
- RUN_ENABLE_CORE_ISOLATION hanya set registry `Enabled`; Memory Integrity juga butuh `hypervisorlaunchtype` — efek bisa tidak langsung.
- RUN_SCHEDULED_CLEANUP membuat task mingguan SYSTEM — wajar, tapi perintah di dalam `/tr` belum diuji runtime.
- RUN_BOOT_TO_BIOS opsi [1] dan [2] menjalankan perintah identik.

## Coverage

- 4.870 baris dibaca penuh; 101 dispatch menu + DNS_MENU + CORE_ISOLATION_MENU + ALL_INTERFACE_DISPATCH diaudit.
- Tidak ada label duplikat; semua `goto`/`call` resolve (kecuali `:eof` yang valid).
- Verifikasi pasca-edit: label/goto re-scan bersih; blok yang diedit dibaca ulang.
