---
name: Bug Report
about: Laporkan bug atau error pada Toolkit_windows.bat
title: "[BUG] "
labels: bug
assignees: ''
---

## Deskripsi Bug

<!-- Jelaskan singkat bug yang terjadi -->

## Langkah Reproduksi

1. Buka PowerShell dan jalankan:
   ```powershell
   $f="$env:TEMP\Toolkit_windows.bat"; iwr -UseB "https://raw.githubusercontent.com/BotHunting/tool-windows/main/Toolkit_windows.bat" -OutFile $f; & $f
   ```
2. Pilih menu nomor: <!-- isi nomor menu, misal [48] -->
3. Ikuti instruksi: <!-- isi langkah detail -->
4. Bug terjadi: <!-- apa yang terjadi -->

## Output / Error

<!-- Paste output, screenshot, atau pesan error di sini -->

```
(tempel output error di sini)
```

## Informasi Sistem

- **Versi Windows**: <!-- hasil `winver`, misal Windows 11 24H2 -->
- **Build**: <!-- `winver` atau `[System.Environment]::OSVersion` -->
- **Jalankan sebagai Administrator**: Ya / Tidak
- **Metode menjalankan**: PowerShell one-liner / File .bat langsung

## Ekspektasi

<!-- Apa yang seharusnya terjadi? -->

## Konteks Tambahan

<!-- Langkah apa pun yang sudah dicoba, workaround, dll -->
