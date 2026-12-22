$lines = Get-Content Toolkit_windows.bat
$depth = 0
$blockStack = New-Object System.Collections.Generic.List[int]
$inBlock = New-Object bool[] ($lines.Count)
for ($i = 0; $i -lt $lines.Count; $i++) {
    $line = $lines[$i]
    # crude: count parens not inside quotes/echo comments
    $open = ([regex]::Matches($line, '\(')).Count
    $close = ([regex]::Matches($line, '\)')).Count
    if ($depth -gt 0) { $inBlock[$i] = $true }
    $depth += $open - $close
    if ($depth -lt 0) { $depth = 0 }
}
for ($i = 0; $i -lt $lines.Count; $i++) {
    if ($lines[$i] -match 'set /p "?(\w+)=') {
        $v = $matches[1]
        if ($inBlock[$i]) {
            # find %v% uses within next 60 lines that are also inBlock
            for ($j = $i + 1; $j -lt [Math]::Min($i + 80, $lines.Count); $j++) {
                if ($inBlock[$j] -and $lines[$j] -match "%(?!TEMP|COMPUTERNAME|OS|date|time|~)[\w]*$v[\w]*%") {
                    Write-Output ("BLOCKBUG line {0}: set/p {1} -> %{1}% used at {2}: {3}" -f ($i+1), $v, ($j+1), $lines[$j].Trim().Substring(0, [Math]::Min(90, $lines[$j].Trim().Length)))
                }
                if (-not $inBlock[$j] -and $j -gt $i + 2) { break }
            }
        }
    }
}
