param(
    [string]$OutputDir = "hostinger-deploy"
)

$ErrorActionPreference = "Stop"

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$targetRoot = Join-Path $projectRoot $OutputDir
$appTarget = Join-Path $targetRoot "laravel_app"
$publicTarget = Join-Path $targetRoot "public_html"

if (Test-Path $targetRoot) {
    Remove-Item -LiteralPath $targetRoot -Recurse -Force
}

New-Item -ItemType Directory -Path $appTarget | Out-Null
New-Item -ItemType Directory -Path $publicTarget | Out-Null

$exclude = @(
    ".github",
    "node_modules",
    "hostinger-deploy",
    "vendor\bin",
    ".git"
)

$excludeArgs = @()
foreach ($item in $exclude) {
    $excludeArgs += "/XD"
    $excludeArgs += (Join-Path $projectRoot $item)
}

$fileExclude = @("*.zip", "*.7z")
$fileExcludeArgs = @()
foreach ($item in $fileExclude) {
    $fileExcludeArgs += "/XF"
    $fileExcludeArgs += $item
}

$appDirs = @(
    "app",
    "bootstrap",
    "config",
    "database",
    "resources",
    "routes",
    "storage",
    "tests",
    "vendor"
)

foreach ($dir in $appDirs) {
    $source = Join-Path $projectRoot $dir
    if (Test-Path $source) {
        $destination = Join-Path $appTarget $dir
        & robocopy $source $destination /E /NFL /NDL /NJH /NJS /NC /NS > $null
    }
}

$appFiles = @(
    ".editorconfig",
    ".env.example",
    ".gitattributes",
    ".gitignore",
    "artisan",
    "composer.json",
    "composer.lock",
    "package.json",
    "package-lock.json",
    "phpunit.xml",
    "vite.config.js",
    "README.md"
)

foreach ($file in $appFiles) {
    $source = Join-Path $projectRoot $file
    if (Test-Path $source) {
        Copy-Item -LiteralPath $source -Destination (Join-Path $appTarget $file) -Force
    }
}

& robocopy (Join-Path $projectRoot "public") $publicTarget /E /NFL /NDL /NJH /NJS /NC /NS > $null

$publicIndex = Join-Path $publicTarget "index.php"
$indexContent = Get-Content -LiteralPath $publicIndex -Raw
$indexContent = $indexContent.Replace("__DIR__.'/../vendor/autoload.php'", "__DIR__.'/../laravel_app/vendor/autoload.php'")
$indexContent = $indexContent.Replace("__DIR__.'/../storage/framework/maintenance.php'", "__DIR__.'/../laravel_app/storage/framework/maintenance.php'")
$indexContent = $indexContent.Replace("__DIR__.'/../bootstrap/app.php'", "__DIR__.'/../laravel_app/bootstrap/app.php'")
Set-Content -LiteralPath $publicIndex -Value $indexContent -NoNewline

$publicHot = Join-Path $publicTarget "hot"
if (Test-Path $publicHot) {
    Remove-Item -LiteralPath $publicHot -Force
}

$appEnvExample = Join-Path $appTarget ".env.hostinger.example"
@"
APP_NAME=TaxiDue
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://your-domain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u967865133_ttTIJ1UMk_taxiduedb
DB_USERNAME=u967865133_ttTIJ1UMk_taxidueuser
DB_PASSWORD=Younesmq12@

BROADCAST_CONNECTION=log
CACHE_STORE=file
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=587
MAIL_USERNAME=no-reply@your-domain.com
MAIL_PASSWORD=CHANGE_ME
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@your-domain.com
MAIL_FROM_NAME=`${APP_NAME}
"@ | Set-Content -LiteralPath $appEnvExample -NoNewline

Write-Output "Hostinger package created in: $targetRoot"
