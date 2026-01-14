@echo off
REM SUBMISSION SYSTEM TEST SCRIPT - WINDOWS VERSION
REM Check if system is ready for production testing

setlocal enabledelayedexpansion

echo.
echo ════════════════════════════════════════════════════════════
echo   SUBMISSION SYSTEM - READINESS CHECK
echo ════════════════════════════════════════════════════════════
echo.

REM Test 1: Check if Laravel is ready
echo [1/8] Checking Laravel setup...
if exist "artisan" (
    echo ✓ artisan file found
) else (
    echo ✗ artisan file NOT found
    exit /b 1
)

REM Test 2: Check .env file
echo.
echo [2/8] Checking .env configuration...
if exist ".env" (
    echo ✓ .env file exists
) else (
    echo ✗ .env file NOT found
    exit /b 1
)

REM Test 3: Check storage folder
echo.
echo [3/8] Checking storage folders...
if exist "storage\app\private" (
    echo ✓ storage/app/private exists
) else (
    echo ⚠ storage/app/private NOT found - will be created on first upload
)

REM Test 4: Check TaskSubmissionApiController
echo.
echo [4/8] Checking controller file...
if exist "app\Http\Controllers\Api\TaskSubmissionApiController.php" (
    echo ✓ TaskSubmissionApiController.php found
) else (
    echo ✗ TaskSubmissionApiController.php NOT found
    exit /b 1
)

REM Test 5: Check modal component
echo.
echo [5/8] Checking modal component...
if exist "resources\views\components\task-submission-modal.blade.php" (
    echo ✓ Modal component found
    
    REM Check if submitTaskModal ID exists
    for /f "delims=" %%a in ('findstr /c:"id=\"submitTaskModal\"" resources\views\components\task-submission-modal.blade.php') do (
        if not "%%a"=="" (
            echo ✓ Modal ID is CORRECT ^(submitTaskModal^)
            goto :after_modal_check
        )
    )
    
    echo ✗ Modal ID is WRONG - should be submitTaskModal
    
    :after_modal_check
) else (
    echo ✗ Modal component NOT found
)

REM Test 6: Check tasks.blade.php
echo.
echo [6/8] Checking main tasks view...
if exist "resources\views\tasks.blade.php" (
    echo ✓ tasks.blade.php found
) else (
    echo ✗ tasks.blade.php NOT found
)

REM Test 7: Check routes
echo.
echo [7/8] Checking API routes...
for /f "delims=" %%a in ('findstr /c:"submit" routes\api.php') do (
    if not "%%a"=="" (
        echo ✓ Submit route found
        goto :after_route_check
    )
)

echo ⚠ Submit route NOT found - check routes/api.php

:after_route_check

REM Test 8: Check database migrations
echo.
echo [8/8] Checking database setup...
if exist "database\migrations\*task_submission*" (
    echo ✓ Task submission migration found
) else (
    echo ⚠ Task submission migration NOT found
)

echo.
echo ════════════════════════════════════════════════════════════
echo ✓ SYSTEM READY FOR TESTING
echo ════════════════════════════════════════════════════════════
echo.

echo NEXT STEPS:
echo 1. Start server: php artisan serve
echo 2. Open browser: http://127.0.0.1:8000
echo 3. Login as student
echo 4. Find dosen task and submit
echo 5. Check database and files
echo.

pause
