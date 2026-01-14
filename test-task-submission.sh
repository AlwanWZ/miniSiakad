#!/bin/bash

# Color codes
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}========================================${NC}"
echo -e "${BLUE}Task Submission System - Testing Script${NC}"
echo -e "${BLUE}========================================${NC}\n"

# Check if Laravel app is running
echo -e "${YELLOW}1. Checking if Laravel server is running...${NC}"
if curl -s http://localhost:8000 > /dev/null; then
    echo -e "${GREEN}✓ Laravel server is running${NC}\n"
else
    echo -e "${RED}✗ Laravel server not running. Start with: php artisan serve${NC}\n"
    exit 1
fi

# Check API route
echo -e "${YELLOW}2. Checking API route...${NC}"
php artisan route:list | grep -i "task.*submit" && echo -e "${GREEN}✓ Routes found${NC}\n" || echo -e "${RED}✗ Routes not found${NC}\n"

# Check controller exists
echo -e "${YELLOW}3. Checking TaskSubmissionApiController...${NC}"
if [ -f "app/Http/Controllers/Api/TaskSubmissionApiController.php" ]; then
    echo -e "${GREEN}✓ Controller exists${NC}\n"
else
    echo -e "${RED}✗ Controller not found${NC}\n"
fi

# Check database
echo -e "${YELLOW}4. Checking database tables...${NC}"
php artisan tinker --execute="
    \$count = \App\Models\TaskSubmission::count();
    echo 'Submissions in database: ' . \$count . PHP_EOL;
    
    \$dosenTasks = \App\Models\DosenTask::count();
    echo 'Dosen tasks: ' . \$dosenTasks . PHP_EOL;
    
    \$students = \App\Models\User::where('role', 'student')->count();
    echo 'Student users: ' . \$students . PHP_EOL;
" 2>/dev/null

# Check logs
echo -e "\n${YELLOW}5. Checking logs for errors...${NC}"
tail -5 storage/logs/laravel.log | grep -i error && echo -e "${RED}Errors found in logs${NC}" || echo -e "${GREEN}✓ No recent errors${NC}"

echo -e "\n${BLUE}========================================${NC}"
echo -e "${GREEN}Testing complete!${NC}"
echo -e "${BLUE}========================================${NC}\n"

echo -e "${YELLOW}Manual Testing Steps:${NC}"
echo "1. Login as student at http://localhost:8000/login"
echo "2. Go to /tasks page"
echo "3. Click Submit button on a dosen task"
echo "4. Select a file and submit"
echo "5. Check if green notification appears"
echo "6. Logout and login as dosen"
echo "7. Go to /dosen/tasks"
echo "8. Click 'Hasil Pengumpulan' to see submission"
echo -e "\n${YELLOW}Debug Tips:${NC}"
echo "- Check browser console (F12) for JavaScript errors"
echo "- Monitor logs: tail -f storage/logs/laravel.log"
echo "- Check network tab for API responses"
echo "- Verify file in: storage/app/private/task-submissions/"
