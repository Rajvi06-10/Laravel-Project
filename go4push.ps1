Set-Location "c:\xampp\htdocs\computer_lab_booking"
git add .
git status --short
git commit -m "Remove page heading, fix filter labels, add Student/Faculty booker type"
git push origin main
Write-Output "PUSH_$LASTEXITCODE"
Remove-Item "c:\xampp\htdocs\computer_lab_booking\go4.ps1" -Force -ErrorAction SilentlyContinue
Remove-Item "c:\xampp\htdocs\computer_lab_booking\go4push.ps1" -Force -ErrorAction SilentlyContinue
