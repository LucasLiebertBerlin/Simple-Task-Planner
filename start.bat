@echo off
echo ========================================
echo Task Planner - Starting Application
echo ========================================
echo.

echo [1/6] Checking Docker installation...
docker --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Docker is not installed or not running!
    echo.
    echo Please:
    echo 1. Install Docker Desktop from: https://www.docker.com/products/docker-desktop/
    echo 2. Start Docker Desktop and wait until it shows "Docker Desktop is running"
    echo 3. Run this script again
    echo.
    pause
    exit /b 1
)
echo ✓ Docker is available

echo.
echo [2/6] Checking Docker daemon...
docker info >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Docker daemon is not running!
    echo.
    echo Please:
    echo 1. Start Docker Desktop
    echo 2. Wait until it shows "Docker Desktop is running"
    echo 3. Run this script again
    echo.
    pause
    exit /b 1
)
echo ✓ Docker daemon is running

echo.
echo [3/6] Preparing backend dependencies...
if not exist "backend\composer.lock" (
    echo Creating composer.lock file...
    docker run --rm -v "%CD%\backend:/app" -w /app composer:2.7 composer install --no-interaction --no-scripts --ignore-platform-reqs
    if exist "backend\vendor" rmdir /s /q "backend\vendor"
    echo ✓ Composer lock file created
) else (
    echo ✓ Composer lock file exists
)

echo.
echo [4/6] Starting Docker containers...
docker compose up -d --build
if %errorlevel% neq 0 (
    echo ERROR: Failed to start containers!
    echo.
    echo Try running: docker compose logs
    pause
    exit /b 1
)
echo ✓ Containers started

echo.
echo [5/6] Waiting for services to be ready...
echo This may take 1-2 minutes for the first start...

:wait_loop
timeout /t 5 /nobreak > nul
curl -s http://localhost:8000/tasks >nul 2>&1
if %errorlevel% equ 0 goto services_ready
echo Still waiting for backend...
goto wait_loop

:services_ready
echo ✓ Backend is ready

echo.
echo [6/6] Checking all services...
docker compose ps

echo.
echo ========================================
echo Application is ready!
echo ========================================
echo.
echo Frontend: http://localhost:5173
echo Backend API: http://localhost:8000/tasks
echo API Docs: http://localhost:8000/api-docs
echo.
echo Press any key to open the frontend in your browser...
pause > nul

start http://localhost:5173

echo.
echo To stop the application, run: docker compose down
echo.
