[CmdletBinding()]
param()

$ErrorActionPreference = 'Stop'
$ProjectRoot = (Resolve-Path $PSScriptRoot).Path
$DeployRoot = Join-Path $ProjectRoot 'deploy'
$HtdocsRoot = Join-Path $DeployRoot 'htdocs'
$Php = (Get-Command php -ErrorAction Stop).Source
$Composer = (Get-Command composer -ErrorAction Stop).Source

function Invoke-Checked([string] $File, [string[]] $Arguments, [string] $Description) {
    & $File @Arguments
    if ($LASTEXITCODE -ne 0) { throw "$Description failed with exit code $LASTEXITCODE." }
}

function Test-ExcludedPath([string] $RelativePath, [string] $Scope) {
    $path = $RelativePath.Replace('\', '/').TrimStart('/').ToLowerInvariant()
    $parts = $path.Split('/')
    if ($parts | Where-Object { $_ -in @('.git', 'node_modules', 'tests', 'deploy') }) { return $true }
    if ($path -match '(^|/)\.env($|\.)') { return $true }
    if ($path -match '(^|/)[^/]*(inspect|debug)[^/]*\.php$') { return $true }
    if ($path -match '(^|/)storage/logs(/|$)|\.log$') { return $true }
    if ($Scope -eq 'app') {
        $allowedRoot = @('app','bootstrap','config','database','resources','routes','storage','vendor','artisan','composer.json','composer.lock','.htaccess')
        if ($parts[0] -notin $allowedRoot) { return $true }
        if ($path -match '(^|/)public(/|$)') { return $true }
        if ($path -match '^bootstrap/cache/[^/]+\.php$') { return $true }
        if ($path -match '^storage/framework/(views|cache|sessions)(/|$)') { return $true }
        if ($path -match '^storage/framework/[^/]+\.php$') { return $true }
    }
    return $false
}

function Copy-FilteredTree([string] $Source, [string] $Destination, [string] $Scope) {
    $sourceRoot = (Resolve-Path -LiteralPath $Source).Path.TrimEnd('\') + '\'
    New-Item -ItemType Directory -Force -Path $Destination | Out-Null
    $pending = [System.Collections.Generic.Stack[System.IO.DirectoryInfo]]::new()
    $pending.Push((Get-Item -LiteralPath $Source))
    while ($pending.Count -gt 0) {
        $directory = $pending.Pop()
        foreach ($item in (Get-ChildItem -LiteralPath $directory.FullName -Force)) {
            if ($item.Attributes -band [IO.FileAttributes]::ReparsePoint) { continue }
            $relative = $item.FullName.Substring($sourceRoot.Length)
            if (Test-ExcludedPath $relative $Scope) { continue }
            $target = Join-Path $Destination $relative
            if ($item.PSIsContainer) {
                New-Item -ItemType Directory -Force -Path $target | Out-Null
                $pending.Push($item)
            } else {
                New-Item -ItemType Directory -Force -Path (Split-Path -Parent $target) | Out-Null
                Copy-Item -LiteralPath $item.FullName -Destination $target -Force
            }
        }
    }
}

function Set-EnvValue([string] $Path, [string] $Name, [string] $Value) {
    $text = [System.IO.File]::ReadAllText($Path)
    $line = "$Name=$Value"
    if ($text -match "(?m)^$([regex]::Escape($Name))=.*$") {
        $text = [regex]::Replace($text, "(?m)^$([regex]::Escape($Name))=.*$", [System.Text.RegularExpressions.MatchEvaluator]{ param($match) $line })
    } else {
        $text = $text.TrimEnd() + "`r`n$line`r`n"
    }
    [System.IO.File]::WriteAllText($Path, $text, [System.Text.UTF8Encoding]::new($false))
}

function Clear-DeploymentRuntimeData([string] $LaravelRoot) {
    foreach ($relative in @('bootstrap/cache','storage/framework/cache','storage/framework/cache/data','storage/framework/sessions','storage/framework/views','storage/logs')) {
        $directory = Join-Path $LaravelRoot $relative
        New-Item -ItemType Directory -Force -Path $directory | Out-Null
        foreach ($item in (Get-ChildItem -LiteralPath $directory -Force)) {
            if ($item.Name -eq '.gitkeep' -and -not $item.PSIsContainer) { continue }
            if ($relative -eq 'storage/framework/cache' -and $item.Name -eq 'data' -and $item.PSIsContainer) { continue }
            Remove-Item -LiteralPath $item.FullName -Recurse -Force
        }
        $keep = Join-Path $directory '.gitkeep'
        if (-not (Test-Path -LiteralPath $keep)) { New-Item -ItemType File -Path $keep | Out-Null }
    }
}

if (-not (Test-Path -LiteralPath (Join-Path $ProjectRoot '.env.production'))) { throw 'Missing .env.production.' }

Write-Host 'Installing production Composer dependencies...'
Invoke-Checked $Composer @('install', '--no-dev', '--optimize-autoloader', '--no-interaction') 'composer install'

Write-Host 'Clearing Laravel caches...'
$savedEnvironment = @{}
foreach ($name in @('APP_ENV','APP_DEBUG','DB_CONNECTION','DB_HOST','DB_PORT','DB_DATABASE','DB_USERNAME','DB_PASSWORD','CACHE_STORE','SESSION_DRIVER','QUEUE_CONNECTION')) {
    $savedEnvironment[$name] = [Environment]::GetEnvironmentVariable($name, 'Process')
}
try {
    $env:APP_ENV = 'local'; $env:APP_DEBUG = 'false'
    $env:DB_CONNECTION = 'mysql'; $env:DB_HOST = '127.0.0.1'; $env:DB_PORT = '3306'
    $env:DB_DATABASE = 'fanhubplus_local'; $env:DB_USERNAME = 'root'; $env:DB_PASSWORD = ''
    $env:CACHE_STORE = 'file'; $env:SESSION_DRIVER = 'file'; $env:QUEUE_CONNECTION = 'sync'
    Invoke-Checked $Php @('artisan', 'optimize:clear') 'php artisan optimize:clear'
} finally {
    foreach ($name in $savedEnvironment.Keys) { [Environment]::SetEnvironmentVariable($name, $savedEnvironment[$name], 'Process') }
}

if (Test-Path -LiteralPath $DeployRoot) {
    $resolvedDeploy = [System.IO.Path]::GetFullPath($DeployRoot)
    if (-not $resolvedDeploy.StartsWith($ProjectRoot + [IO.Path]::DirectorySeparatorChar, [StringComparison]::OrdinalIgnoreCase)) { throw 'Refusing to remove a deploy folder outside the project root.' }
    Remove-Item -LiteralPath $DeployRoot -Recurse -Force
}
New-Item -ItemType Directory -Force -Path $HtdocsRoot | Out-Null
Copy-FilteredTree (Join-Path $ProjectRoot 'public') $HtdocsRoot 'public'
Copy-FilteredTree $ProjectRoot (Join-Path $HtdocsRoot 'laravel') 'app'

$laravelEnv = Join-Path $HtdocsRoot 'laravel\.env'
Copy-Item -LiteralPath (Join-Path $ProjectRoot '.env.production') -Destination $laravelEnv -Force
Copy-Item -LiteralPath (Join-Path $ProjectRoot '.htaccess') -Destination (Join-Path $HtdocsRoot 'laravel\.htaccess') -Force
foreach ($entry in @{
    DB_HOST = 'YOUR_INFINITYFREE_MYSQL_HOST'; DB_DATABASE = 'YOUR_INFINITYFREE_DATABASE_NAME'
    DB_USERNAME = 'YOUR_INFINITYFREE_DATABASE_USERNAME'; DB_PASSWORD = 'YOUR_INFINITYFREE_DATABASE_PASSWORD'
    MAIL_HOST = 'YOUR_SMTP_HOST'; MAIL_PORT = '587'; MAIL_USERNAME = 'YOUR_SMTP_USERNAME'
    MAIL_PASSWORD = 'YOUR_SMTP_PASSWORD'; MAIL_ENCRYPTION = 'tls'; MAIL_FROM_ADDRESS = 'YOUR_FROM_EMAIL_ADDRESS'
}.GetEnumerator()) { Set-EnvValue $laravelEnv $entry.Key $entry.Value }

# Keep required writable directories present, but leave runtime caches and logs empty.
foreach ($relative in @('storage/app/public','storage/framework/cache','storage/framework/cache/data','storage/framework/sessions','storage/framework/views','storage/logs','bootstrap/cache')) {
    $directory = Join-Path (Join-Path $HtdocsRoot 'laravel') $relative
    New-Item -ItemType Directory -Force -Path $directory | Out-Null
    $keep = Join-Path $directory '.gitkeep'
    if (-not (Test-Path -LiteralPath $keep)) { New-Item -ItemType File -Path $keep | Out-Null }
}

$readme = @'
Fan Hub Plus upload steps

1. Edit deploy/htdocs/laravel/.env. Fill in the database and SMTP lines.
2. Upload everything inside deploy/htdocs to InfinityFree htdocs. Use Online File Manager folder upload or FTP.
3. Set permissions to 755 on laravel/storage and laravel/bootstrap/cache.
'@
Set-Content -LiteralPath (Join-Path $DeployRoot 'README.txt') -Value $readme -Encoding UTF8

$requiredPaths = @('index.php','.htaccess','build/manifest.json','laravel/vendor/autoload.php','laravel/bootstrap/app.php','laravel/artisan','laravel/composer.json','laravel/.env','laravel/.htaccess')
foreach ($relative in $requiredPaths) {
    $path = Join-Path $HtdocsRoot ($relative.Replace('/', '\'))
    if (-not (Test-Path -LiteralPath $path)) { throw "Deployment structure missing $relative" }
}

# Exercise the staged copy using local-only process settings; restore the placeholder .env bytes afterward.
$stagedEnvBytes = [System.IO.File]::ReadAllBytes($laravelEnv)
$previous = @{}
$testEnv = @{ APP_ENV='production'; APP_DEBUG='true'; APP_URL='http://127.0.0.1:18765'; DB_CONNECTION='mysql'; DB_HOST='127.0.0.1'; DB_PORT='3306'; DB_DATABASE='fanhubplus_local'; DB_USERNAME='root'; DB_PASSWORD=''; CACHE_STORE='file'; SESSION_DRIVER='file'; QUEUE_CONNECTION='sync' }
foreach ($key in $testEnv.Keys) { $previous[$key] = [Environment]::GetEnvironmentVariable($key, 'Process'); [Environment]::SetEnvironmentVariable($key, $testEnv[$key], 'Process'); Set-EnvValue $laravelEnv $key ([string]$testEnv[$key]) }
$routerPath = Join-Path $HtdocsRoot 'router-smoke.php'
$server = $null
try {
    @'
<?php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) { return false; }
require __DIR__ . '/index.php';
'@ | Set-Content -LiteralPath $routerPath -Encoding ascii
    $server = Start-Process -FilePath $Php -ArgumentList @('-S','127.0.0.1:18765','-t',$HtdocsRoot,$routerPath) -WorkingDirectory $HtdocsRoot -WindowStyle Hidden -PassThru
$homeResponse = $null
    for ($attempt=0; $attempt -lt 20; $attempt++) {
        Start-Sleep -Milliseconds 500
        try { $homeResponse = Invoke-WebRequest -Uri 'http://127.0.0.1:18765/' -UseBasicParsing -TimeoutSec 5; break } catch { if ($attempt -eq 19) { throw } }
    }
    if ($homeResponse.StatusCode -ne 200) { throw "Homepage returned HTTP $($homeResponse.StatusCode)." }
    $missing = 0
    try { $response = Invoke-WebRequest -Uri 'http://127.0.0.1:18765/__fan_hub_missing_test__' -UseBasicParsing -TimeoutSec 5; $missing = [int]$response.StatusCode } catch { if ($_.Exception.Response) { $missing = [int]$_.Exception.Response.StatusCode } }
    if ($missing -ne 404) { throw "Unknown URL returned HTTP $missing instead of 404." }
    Write-Host 'Smoke test passed: homepage 200; unknown URL 404.'
} finally {
    if ($server -and -not $server.HasExited) { Stop-Process -Id $server.Id -Force }
    foreach ($key in $previous.Keys) { [Environment]::SetEnvironmentVariable($key, $previous[$key], 'Process') }
    [System.IO.File]::WriteAllBytes($laravelEnv, $stagedEnvBytes)
    Remove-Item -LiteralPath $routerPath -Force -ErrorAction SilentlyContinue
}

Clear-DeploymentRuntimeData (Join-Path $HtdocsRoot 'laravel')

$files = @(Get-ChildItem -LiteralPath $HtdocsRoot -File -Force -Recurse)
$totalBytes = ($files | Measure-Object -Property Length -Sum).Sum
Write-Host ("Deployment folder ready: {0}" -f $HtdocsRoot)
Write-Host ("Files: {0}; size: {1:N2} MB ({2:N0} bytes)." -f $files.Count, ($totalBytes / 1MB), $totalBytes)
