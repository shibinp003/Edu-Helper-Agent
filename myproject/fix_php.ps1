$phpIniPath = "C:\Program Files\php\php.ini"
$content = Get-Content $phpIniPath
$content = $content -replace ';extension=pdo_mysql', 'extension=pdo_mysql'
Set-Content -Path $phpIniPath -Value $content
Write-Host "php.ini has been successfully updated. Press any key to exit..."
$Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
