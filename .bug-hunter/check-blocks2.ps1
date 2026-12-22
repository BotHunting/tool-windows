$lines = Get-Content Toolkit_windows.bat
$depth = 0
$inBlock = New-Object bool[] ($lines.Count)
for ($i = 0; $i -lt $lines.Count; $i++) {
    $line = $lines[$i]
    if ($depth -gt 0) { $inBlock[$i] = $true }
    $open = ([regex]::Matches($line, '\(')).Count
    $close = ([regex]::Matches($line, '\)')).Count
    $depth += $open - $close
    if ($depth -lt 0) { $depth = 0 }
}
for ($i = 0; $i -lt $lines.Count; $i++) {
    if ($inBlock[$i] -and $lines[$i] -match '^\s*set "(\w+)=') {
        $v = $matches[1]
        for ($j = $i + 1; $j -lt [Math]::Min($i + 80, $lines.Count); $j++) {
            if (-not $inBlock[$j]) { break }
            if ($lines[$j] -match "%$v%") {
                Write-Output ("SETBUG line {0}: set {1} -> %{1}% used at {2}: {3}" -f ($i+1), $v, ($j+1), $lines[$j].Trim().Substring(0, [Math]::Min(90, $lines[$j].Trim().Length)))
            }
        }
    }
}
