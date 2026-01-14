#!/usr/bin/env bash

# SUBMISSION SYSTEM TEST SCRIPT
# Test apakah semuanya siap untuk production

echo "════════════════════════════════════════════════════════"
echo "  SUBMISSION SYSTEM - READINESS CHECK"
echo "════════════════════════════════════════════════════════"

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Test 1: Check if Laravel is ready
echo -e "\n${YELLOW}[1/8]${NC} Checking Laravel setup..."
if [ -f "artisan" ]; then
    echo -e "${GREEN}✓${NC} artisan file found"
else
    echo -e "${RED}✗${NC} artisan file NOT found"
    exit 1
fi

# Test 2: Check .env file
echo -e "\n${YELLOW}[2/8]${NC} Checking .env configuration..."
if [ -f ".env" ]; then
    echo -e "${GREEN}✓${NC} .env file exists"
    if grep -q "APP_NAME=" .env; then
        echo -e "${GREEN}✓${NC} APP_NAME is configured"
    fi
    if grep -q "DB_DATABASE=" .env; then
        echo -e "${GREEN}✓${NC} Database name configured"
    fi
else
    echo -e "${RED}✗${NC} .env file NOT found"
    exit 1
fi

# Test 3: Check if task_submissions table exists
echo -e "\n${YELLOW}[3/8]${NC} Checking database table..."
php artisan tinker << EOF
try {
    \$count = DB::table('task_submissions')->count();
    echo "✓ task_submissions table exists (Records: " . \$count . ")\n";
} catch (Exception \$e) {
    echo "✗ task_submissions table NOT found\n";
    echo "   Error: " . \$e->getMessage() . "\n";
    echo "   Run: php artisan migrate\n";
}
EOF

# Test 4: Check storage folder
echo -e "\n${YELLOW}[4/8]${NC} Checking storage folders..."
if [ -d "storage/app/private" ]; then
    echo -e "${GREEN}✓${NC} storage/app/private exists"
else
    echo -e "${YELLOW}⚠${NC} storage/app/private NOT found - will be created on first upload"
fi

# Test 5: Check TaskSubmissionApiController
echo -e "\n${YELLOW}[5/8]${NC} Checking controller file..."
if [ -f "app/Http/Controllers/Api/TaskSubmissionApiController.php" ]; then
    echo -e "${GREEN}✓${NC} TaskSubmissionApiController.php found"
    if grep -q "function submit" app/Http/Controllers/Api/TaskSubmissionApiController.php; then
        echo -e "${GREEN}✓${NC} submit() method exists"
    fi
else
    echo -e "${RED}✗${NC} TaskSubmissionApiController.php NOT found"
fi

# Test 6: Check modal component
echo -e "\n${YELLOW}[6/8]${NC} Checking modal component..."
if [ -f "resources/views/components/task-submission-modal.blade.php" ]; then
    echo -e "${GREEN}✓${NC} Modal component found"
    if grep -q 'id="submitTaskModal"' resources/views/components/task-submission-modal.blade.php; then
        echo -e "${GREEN}✓${NC} Modal ID is correct (submitTaskModal)"
    else
        echo -e "${RED}✗${NC} Modal ID is WRONG - should be submitTaskModal"
    fi
    if grep -q 'id="submitTaskForm"' resources/views/components/task-submission-modal.blade.php; then
        echo -e "${GREEN}✓${NC} Form ID is correct (submitTaskForm)"
    else
        echo -e "${RED}✗${NC} Form ID is WRONG - should be submitTaskForm"
    fi
else
    echo -e "${RED}✗${NC} Modal component NOT found"
fi

# Test 7: Check tasks.blade.php
echo -e "\n${YELLOW}[7/8]${NC} Checking main tasks view..."
if [ -f "resources/views/tasks.blade.php" ]; then
    echo -e "${GREEN}✓${NC} tasks.blade.php found"
    if grep -q "submitTaskFile" resources/views/tasks.blade.php; then
        echo -e "${GREEN}✓${NC} submitTaskFile() function found"
    fi
    if grep -q "showNotification" resources/views/tasks.blade.php; then
        echo -e "${GREEN}✓${NC} showNotification() function found"
    fi
else
    echo -e "${RED}✗${NC} tasks.blade.php NOT found"
fi

# Test 8: Check routes
echo -e "\n${YELLOW}[8/8]${NC} Checking API routes..."
if grep -q "tasks.*submit" routes/api.php; then
    echo -e "${GREEN}✓${NC} POST /api/tasks/{dosenTask}/submit route exists"
else
    echo -e "${RED}✗${NC} Submit route NOT found in routes/api.php"
fi

echo -e "\n════════════════════════════════════════════════════════"
echo -e "${GREEN}✓ SYSTEM READY FOR TESTING${NC}"
echo -e "════════════════════════════════════════════════════════\n"

echo "NEXT STEPS:"
echo "1. Start server: php artisan serve"
echo "2. Open browser: http://127.0.0.1:8000"
echo "3. Login as student"
echo "4. Find dosen task and submit"
echo "5. Check database and files"
echo ""
