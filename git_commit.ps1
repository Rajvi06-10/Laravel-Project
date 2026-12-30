Set-Location "c:\xampp\htdocs\computer_lab_booking"
git add .
git status --short
git commit -m "Add authentication: login, register, logout

- AuthController with login, register, logout methods
- Login and register Blade views with beige/brown theme
- Routes protected with auth middleware (bookings require login)
- Guest middleware on login/register routes
- Navbar shows user name, avatar initials, and logout button
- Session and cache switched to file driver for reliability
- Redirect to login when unauthenticated user visits /bookings"
Write-Output "COMMIT_EXIT_$LASTEXITCODE"
git push origin main
Write-Output "PUSH_EXIT_$LASTEXITCODE"
