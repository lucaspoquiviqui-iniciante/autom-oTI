$ErrorActionPreference = 'Stop'

Set-Location $PSScriptRoot
$env:Path = "C:\php;C:\Windows\System32;C:\Windows;$env:Path"

& 'C:\php\php.exe' artisan serve --host=127.0.0.1 --port=8000 *>&1 |
    Tee-Object -FilePath (Join-Path $PSScriptRoot 'storage\logs\artisan-serve.ps.log')
