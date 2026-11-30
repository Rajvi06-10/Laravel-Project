$repo = "c:\xampp\htdocs\computer_lab_booking"
$remote = "https://github.com/Rajvi06-10/Laravel-Project.git"

Set-Location $repo

# Set remote origin
git remote add origin $remote
Write-Output "REMOTE_ADDED"

# Set default branch to main
git branch -M main
Write-Output "BRANCH_SET"

# Stage all tracked files (respecting .gitignore)
git add .
Write-Output "FILES_STAGED"

# Show what will be committed
Write-Output "=== FILES TO COMMIT ==="
git status --short | Select-Object -First 30
Write-Output "..."

# Commit
git commit -m "Initial commit: Laravel Computer Lab Booking System

- Laravel 12 project with full CRUD operations
- Booking model, migration, factory, and seeder
- BookingController with index, create, store, show, edit, update, destroy
- Blade views with beige and brown color theme
- Responsive layout with navbar, pagination, filters and status badges
- MySQL database configuration
- 20 sample bookings seeded"

Write-Output "COMMIT_EXIT_$LASTEXITCODE"

# Push to GitHub
Write-Output "=== PUSHING TO GITHUB ==="
git push -u origin main
Write-Output "PUSH_EXIT_$LASTEXITCODE"
