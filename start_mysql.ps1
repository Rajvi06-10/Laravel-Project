$mysql = "C:\xampp\mysql\bin\mysqld.exe"
if (-not (Test-Path $mysql)) { Write-Output "MYSQLD_NOT_FOUND"; exit 1 }

# Check if MySQL is already running
$running = Get-Process -Name "mysqld" -ErrorAction SilentlyContinue
if ($running) {
    Write-Output "MYSQL_ALREADY_RUNNING"
} else {
    Write-Output "STARTING_MYSQL..."
    Start-Process -FilePath $mysql -ArgumentList "--defaults-file=C:\xampp\mysql\bin\my.ini" -NoNewWindow
    Start-Sleep -Seconds 6
    $running = Get-Process -Name "mysqld" -ErrorAction SilentlyContinue
    if ($running) { Write-Output "MYSQL_STARTED_OK" } else { Write-Output "MYSQL_START_FAILED" }
}

# Quick connection test
$testConn = C:\xampp\mysql\bin\mysql.exe -u root -e "SELECT 'CONNECTED' AS status;" 2>&1
Write-Output $testConn
Write-Output "DONE"
