$php = "C:\xampp\php\php.exe"
$artisan = "c:\xampp\htdocs\computer_lab_booking\artisan"
$cwd = "c:\xampp\htdocs\computer_lab_booking"

# 1. Route list
Write-Output "=== ROUTES ==="
$p = Start-Process -FilePath $php -ArgumentList $artisan,"route:list" -WorkingDirectory $cwd -NoNewWindow -Wait -PassThru -RedirectStandardOutput "$cwd\va_out.txt" -RedirectStandardError "$cwd\va_err.txt"
Get-Content "$cwd\va_out.txt" | Select-String -Pattern "login|register|logout|bookings"

# 2. Start server
$server = Start-Process -FilePath $php -ArgumentList $artisan,"serve","--port=8001" -WorkingDirectory $cwd -NoNewWindow -PassThru -RedirectStandardOutput "$cwd\srv.txt" -RedirectStandardError "$cwd\srv_e.txt"
Start-Sleep -Seconds 5
Write-Output "Server PID: $($server.Id)"

# 3. Test endpoints
Write-Output "`n=== ENDPOINT TESTS ==="
$tests = @(
    @{url="http://127.0.0.1:8001/login";    name="Login page"},
    @{url="http://127.0.0.1:8001/register"; name="Register page"},
    @{url="http://127.0.0.1:8001/bookings"; name="Bookings (redirects to login)"}
)
foreach ($t in $tests) {
    try {
        $r = Invoke-WebRequest -Uri $t.url -UseBasicParsing -TimeoutSec 10 -MaximumRedirection 0 -ErrorAction SilentlyContinue
        Write-Output "$($t.name) => HTTP $($r.StatusCode), len=$($r.Content.Length)"
    } catch {
        $code = $_.Exception.Response.StatusCode.value__
        Write-Output "$($t.name) => HTTP $code (redirect/error expected for protected route)"
    }
}

# 4. Stop server
Stop-Process -Id $server.Id -Force -ErrorAction SilentlyContinue
Write-Output "`nServer stopped"

# Cleanup
Remove-Item "$cwd\va_out.txt","$cwd\va_err.txt","$cwd\srv.txt","$cwd\srv_e.txt" -Force -ErrorAction SilentlyContinue
Write-Output "DONE"
