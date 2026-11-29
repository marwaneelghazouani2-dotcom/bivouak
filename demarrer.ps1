# Demarre Bivouak avec Docker (Windows PowerShell).
# Si un port est deja pris sur la machine, en choisit un libre et met .env a jour.
# Lancer depuis le dossier du projet :  powershell -ExecutionPolicy Bypass -File .\demarrer.ps1
# Proprietaire : Marouane

$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
if (-not (Test-Path .env)) { Copy-Item .env.example .env }

# Arreter nos propres conteneurs pour liberer nos ports (les donnees de la base sont conservees)
docker compose down

$fichier = Join-Path $PSScriptRoot '.env'
$lignes = [System.Collections.Generic.List[string]]([IO.File]::ReadAllLines($fichier))
$defauts = [ordered]@{ APP_PORT = 8080; PMA_PORT = 8081; MAILPIT_PORT = 8025; DB_FORWARD_PORT = 3307 }

function Test-PortLibre([int]$port) {
    -not (Get-NetTCPConnection -State Listen -LocalPort $port -ErrorAction SilentlyContinue)
}
function Set-Variable-Env([string]$cle, [string]$valeur) {
    $i = $lignes.FindIndex({ param($l) $l -match "^$cle=" })
    if ($i -ge 0) { $lignes[$i] = "$cle=$valeur" } else { $lignes.Add("$cle=$valeur") }
}

$choisis = @{}
foreach ($cle in $defauts.Keys) {
    $l = $lignes | Where-Object { $_ -match "^$cle=(\d+)" } | Select-Object -First 1
    $port = if ($l) { [int]($l -replace "^$cle=", '') } else { $defauts[$cle] }
    $depart = $port
    while (-not (Test-PortLibre $port) -or $choisis.ContainsValue($port)) { $port++ }
    if ($port -ne $depart) { Write-Host "Port $depart deja pris -> $cle=$port" -ForegroundColor Yellow }
    Set-Variable-Env $cle $port
    $choisis[$cle] = $port
}
Set-Variable-Env 'APP_URL' "http://localhost:$($choisis['APP_PORT'])"
[IO.File]::WriteAllLines($fichier, $lignes, (New-Object System.Text.UTF8Encoding($false)))

docker compose up -d --build
if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

Write-Host ""
Write-Host "Site        : http://localhost:$($choisis['APP_PORT'])" -ForegroundColor Green
Write-Host "phpMyAdmin  : http://localhost:$($choisis['PMA_PORT'])  (bivouak / bivouak)" -ForegroundColor Green
Write-Host "Emails      : http://localhost:$($choisis['MAILPIT_PORT'])" -ForegroundColor Green
Write-Host "1er demarrage : composer install prend quelques minutes. Attendre 'apache2 -D FOREGROUND' (Ctrl+C pour quitter les logs)."
Write-Host ""
docker compose logs -f app
