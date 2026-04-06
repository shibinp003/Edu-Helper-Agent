$ErrorActionPreference = "Stop"

$phpDir = "C:\Users\rahul\php"
$phpUrl = "https://windows.php.net/downloads/releases/php-8.3.30-nts-Win32-vs16-x64.zip"
$zipPath = "C:\Users\rahul\php.zip"
$composerUrl = "https://getcomposer.org/composer.phar"

Write-Host "Creating PHP directory at $phpDir"
if (-not (Test-Path $phpDir)) {
    New-Item -ItemType Directory -Path $phpDir
}

Write-Host "Downloading PHP..."
curl.exe -L -o $zipPath $phpUrl

Write-Host "Extracting PHP..."
Expand-Archive -Path $zipPath -DestinationPath $phpDir -Force

Write-Host "Cleaning up ZIP..."
Remove-Item $zipPath

Write-Host "Configuring php.ini..."
Copy-Item -Path "$phpDir\php.ini-development" -Destination "$phpDir\php.ini" -Force
(Get-Content "$phpDir\php.ini") -replace ';extension_dir = "ext"', 'extension_dir = "ext"' | Set-Content "$phpDir\php.ini"
(Get-Content "$phpDir\php.ini") -replace ';extension=openssl', 'extension=openssl' | Set-Content "$phpDir\php.ini"
(Get-Content "$phpDir\php.ini") -replace ';extension=mbstring', 'extension=mbstring' | Set-Content "$phpDir\php.ini"
(Get-Content "$phpDir\php.ini") -replace ';extension=curl', 'extension=curl' | Set-Content "$phpDir\php.ini"
(Get-Content "$phpDir\php.ini") -replace ';extension=fileinfo', 'extension=fileinfo' | Set-Content "$phpDir\php.ini"
(Get-Content "$phpDir\php.ini") -replace ';extension=zip', 'extension=zip' | Set-Content "$phpDir\php.ini"
(Get-Content "$phpDir\php.ini") -replace ';extension=pdo_mysql', 'extension=pdo_mysql' | Set-Content "$phpDir\php.ini"
(Get-Content "$phpDir\php.ini") -replace ';extension=pdo_sqlite', 'extension=pdo_sqlite' | Set-Content "$phpDir\php.ini"
(Get-Content "$phpDir\php.ini") -replace ';extension=sqlite3', 'extension=sqlite3' | Set-Content "$phpDir\php.ini"
(Get-Content "$phpDir\php.ini") -replace ';extension=intl', 'extension=intl' | Set-Content "$phpDir\php.ini"

Write-Host "Downloading Composer..."
curl.exe -L -o "$phpDir\composer.phar" $composerUrl
Set-Content -Path "$phpDir\composer.bat" -Value "@php `"%~dp0composer.phar`" %*"

Write-Host "Updating PATH variable..."
$userPath = [Environment]::GetEnvironmentVariable("PATH", "User")
if ($userPath -notlike "*$phpDir*") {
    [Environment]::SetEnvironmentVariable("PATH", "$userPath;$phpDir", "User")
    $env:PATH = "$env:PATH;$phpDir"
}

Write-Host "Installation Complete! PHP Version:"
& "$phpDir\php.exe" -v
Write-Host "Composer Version:"
& "$phpDir\composer.bat" -V
