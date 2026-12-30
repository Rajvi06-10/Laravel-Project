$php = "C:\xampp\php\php.exe"; $cwd = "c:\xampp\htdocs\computer_lab_booking"
& $php "$cwd\artisan" migrate --force
& $php "$cwd\artisan" view:clear
Write-Output "DONE"
