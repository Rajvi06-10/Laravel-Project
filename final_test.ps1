$php = "C:\xampp\php\php.exe"
$artisan = "c:\xampp\htdocs\computer_lab_booking\artisan"
$cwd = "c:\xampp\htdocs\computer_lab_booking"

$server = Start-Process -FilePath $php -ArgumentList $artisan,"serve","--port=8004" -WorkingDirectory $cwd -NoNewWindow -PassThru -RedirectStandardOutput "$cwd\ft_srv.txt" -RedirectStandardError "$cwd\ft_err.txt"
Start-Sleep -Seconds 5

$tests = @(
    @{url="http://127.0.0.1:8004/login";    expect=200; name="Login page"},
    @{url="http://127.0.0.1:8004/register"; expect=200; name="Register page"},
    @{url="http://127.0.0.1:8004/bookings"; expect=302; name="Bookings (must redirect to login)"}
)

$allPass = $true
foreach ($t in $tests) {
    try {
        $r = Invoke-WebRequest -Uri $t.url -UseBasicParsing -TimeoutSec 10 -MaximumRedirection 0 -ErrorAction Stop
        $ok = $r.StatusCode -eq $t.expect
        if (-not $ok) { $allPass = $false }
        Write-Output "$($t.name) => HTTP $($r.StatusCode) $(if($ok){'✓ PASS'}else{'✗ FAIL (expected '+$t.expect+')'})"
    } catch [System.Net.WebException] {
        $code = [int]$_.Exception.Response.StatusCode
        $ok = $code -eq $t.expect
        if (-not $ok) { $allPass = $false }
        Write-Output "$($t.name) => HTTP $code $(if($ok){'✓ PASS'}else{'✗ FAIL (expected '+$t.expect+')'})"
    }
}

Write-Output "`n$(if($allPass){'ALL TESTS PASSED'}else{'SOME TESTS FAILED'})"

Stop-Process -Id $server.Id -Force -ErrorAction SilentlyContinue
Remove-Item "$cwd\ft_srv.txt","$cwd\ft_err.txt","$cwd\start_mysql.ps1","$cwd\final_test.ps1","$cwd\verify_auth.ps1" -Force -ErrorAction SilentlyContinue
