# Run artisan / composer commands with PHP 8.4 (WinGet install).
param(
    [Parameter(ValueFromRemainingArguments = $true)]
    [string[]]$Args
)

$candidates = @(
    "$env:LOCALAPPDATA\Microsoft\WinGet\Packages\PHP.PHP.8.4_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe",
    "C:\Program Files\PHP\8.4\php.exe"
)

$php = $candidates | Where-Object { Test-Path $_ } | Select-Object -First 1
if (-not $php) {
    Write-Error "PHP 8.4 not found. Run: winget install --id PHP.PHP.8.4 -e"
    exit 1
}

& $php @Args
exit $LASTEXITCODE
