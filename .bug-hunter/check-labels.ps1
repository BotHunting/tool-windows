$labels = Select-String -Path Toolkit_windows.bat -Pattern '^\s*:(\w+)' | ForEach-Object { $_.Matches[0].Groups[1].Value }
$gotos = Select-String -Path Toolkit_windows.bat -Pattern 'goto\s+(\w+)' | ForEach-Object { $_.Matches[0].Groups[1].Value }
Write-Output '--- goto targets without label ---'
$gotos | Where-Object { $_ -notin $labels -and $_ -notmatch '^\.' } | Sort-Object -Unique
Write-Output '--- labels never targeted (excluding MAIN_MENU, EOF-like) ---'
$labels | Where-Object { $_ -notin $gotos -and $_ -ne 'MAIN_MENU' } | Sort-Object -Unique
