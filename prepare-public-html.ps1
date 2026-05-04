param(
    [string]$OutputDir = "hostinger-public-only"
)

$ErrorActionPreference = "Stop"

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$targetRoot = Join-Path $projectRoot $OutputDir
$coreTarget = Join-Path $targetRoot "core"

if (Test-Path $targetRoot) {
    Remove-Item -LiteralPath $targetRoot -Recurse -Force
}

New-Item -ItemType Directory -Path $coreTarget | Out-Null

Write-Host "Copiage des fichiers vers le dossier 'core'..." -ForegroundColor Cyan

$exclude = @(".github", "node_modules", "hostinger-deploy", "hostinger-public-only", ".git", "public")
$appDirs = Get-ChildItem -Path $projectRoot -Directory
foreach ($dir in $appDirs) {
    if ($exclude -notcontains $dir.Name) {
        $destination = Join-Path $coreTarget $dir.Name
        & robocopy $dir.FullName $destination /E /NFL /NDL /NJH /NJS /NC /NS > $null
    }
}

$appFiles = Get-ChildItem -Path $projectRoot -File
foreach ($file in $appFiles) {
    if ($file.Name -ne "app.zip" -and $file.Name -ne "prepare-hostinger.ps1" -and $file.Name -ne "prepare-public-html.ps1") {
        Copy-Item -LiteralPath $file.FullName -Destination (Join-Path $coreTarget $file.Name) -Force
    }
}

Write-Host "Copiage du contenu de 'public' vers la racine..." -ForegroundColor Cyan
& robocopy (Join-Path $projectRoot "public") $targetRoot /E /NFL /NDL /NJH /NJS /NC /NS > $null

Write-Host "Mise à jour de index.php..." -ForegroundColor Cyan
$publicIndex = Join-Path $targetRoot "index.php"
$indexContent = Get-Content -LiteralPath $publicIndex -Raw
$indexContent = $indexContent.Replace("__DIR__.'/../vendor/autoload.php'", "__DIR__.'/core/vendor/autoload.php'")
$indexContent = $indexContent.Replace("__DIR__.'/../storage/framework/maintenance.php'", "__DIR__.'/core/storage/framework/maintenance.php'")
$indexContent = $indexContent.Replace("__DIR__.'/../bootstrap/app.php'", "__DIR__.'/core/bootstrap/app.php'")
Set-Content -LiteralPath $publicIndex -Value $indexContent -NoNewline

Write-Host "Terminé ! Tout le contenu du dossier '$OutputDir' doit être copié DANS votre public_html." -ForegroundColor Green
