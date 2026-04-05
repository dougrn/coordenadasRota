# Exemplo: PowerShell (Windows)

$apiUrl = "http://localhost:8001/index.php"

$payload = @{
    origin = @{
        lat = -26.3061504
        lng = -49.5484928
    }
    destination = @{
        lat = -25.09911607451267
        lng = -50.15834329783144
    }
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod `
        -Method Post `
        -Uri $apiUrl `
        -ContentType 'application/json' `
        -Body $payload `
        -ErrorAction Stop

    Write-Host "✓ Sucesso! Encontradas $($response.Count) rota(s):" -ForegroundColor Green
    
    for ($i = 0; $i -lt $response.Count; $i++) {
        Write-Host "  Rota $($i + 1): $($response[$i]) km"
    }
}
catch {
    Write-Host "✗ Erro: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}
