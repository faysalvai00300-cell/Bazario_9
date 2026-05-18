$headers = @{
    "Authorization" = "token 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"
}
$body = @{
    name = "Bazario_5"
    private = $true
} | ConvertTo-Json

$response = Invoke-RestMethod -Uri "https://api.github.com/user/repos" -Method Post -Headers $headers -Body $body -ContentType "application/json"
Write-Host "Created Repository: $($response.html_url)"
