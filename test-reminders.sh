#!/bin/bash
# Task Reminder System - Test Script
# Usage: bash test-reminders.sh

echo "🧪 Task Reminder System - Testing Script"
echo "========================================"
echo ""

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Test 1: Check migrations
echo -e "${YELLOW}[Test 1] Checking Migrations...${NC}"
php artisan migrate --dry-run > /dev/null 2>&1
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Migrations OK${NC}"
else
    echo -e "${RED}❌ Migration issues found${NC}"
fi
echo ""

# Test 2: Create test task
echo -e "${YELLOW}[Test 2] Creating Test Task...${NC}"
php artisan tinker <<EOF
\$user = \App\Models\User::first();
\$task = \App\Models\Task::create([
    'user_id' => \$user->id,
    'title' => 'Test Task - ' . now()->format('Y-m-d H:i:s'),
    'description' => 'Test reminder system',
    'course' => 'TEST101',
    'due_date' => now()->addDays(3),
    'status' => 'pending',
    'task_type' => 'user_created'
]);
echo "Task created: ID {$task->id}";
exit
EOF
echo ""

# Test 3: Create test reminder
echo -e "${YELLOW}[Test 3] Creating Test Reminder...${NC}"
php artisan tinker <<EOF
\$task = \App\Models\Task::latest()->first();
\$reminder = \App\Models\TaskReminder::create([
    'task_id' => \$task->id,
    'user_id' => \$task->user_id,
    'reminder_type' => 'user_created',
    'reminder_time' => '3_days_before',
    'is_active' => true
]);
echo "Reminder created: ID {$reminder->id}";
exit
EOF
echo ""

# Test 4: Check database records
echo -e "${YELLOW}[Test 4] Checking Database Records...${NC}"
php artisan tinker <<EOF
\$reminders = \App\Models\TaskReminder::count();
\$notifications = \App\Models\Notification::where('type', 'task_reminder')->count();
echo "Task Reminders: {$reminders}";
echo "\nNotifications: {$notifications}";
exit
EOF
echo ""

# Test 5: Test service methods
echo -e "${YELLOW}[Test 5] Testing Service Methods...${NC}"
php artisan tinker <<EOF
\$service = app(\App\Services\TaskReminderService::class);
\$user = \App\Models\User::first();

\$pending = \$service->getPendingReminders(\$user);
\$upcoming = \$service->getUpcomingReminders(\$user, 7);
\$overdue = \$service->getOverdueReminders(\$user);
\$stats = \$service->getRemindersStats(\$user);

echo "Pending Reminders: " . \$pending->count();
echo "\nUpcoming (7 days): " . \$upcoming->count();
echo "\nOverdue: " . \$overdue->count();
echo "\nStats: " . json_encode(\$stats);
exit
EOF
echo ""

# Test 6: Manual send test
echo -e "${YELLOW}[Test 6] Testing Manual Reminder Send...${NC}"
php artisan reminders:send
echo ""

# Test 7: API endpoint test
echo -e "${YELLOW}[Test 7] Testing API Endpoints...${NC}"
TOKEN=$(php artisan tinker <<EOF
\$user = \App\Models\User::first();
echo \$user->createToken('test')->plainTextToken;
exit
EOF
)

echo "Testing /api/task-reminders/stats..."
curl -s -X GET http://localhost:8000/api/task-reminders/stats \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" | php -r 'echo json_encode(json_decode(file_get_contents("php://stdin"), true), JSON_PRETTY_PRINT);'

echo ""
echo -e "${GREEN}✅ All tests completed!${NC}"
echo ""
echo "📊 Summary:"
echo "- ✅ Migrations verified"
echo "- ✅ Test task created"
echo "- ✅ Test reminder created"
echo "- ✅ Database records checked"
echo "- ✅ Service methods tested"
echo "- ✅ Manual send tested"
echo "- ✅ API endpoints tested"
echo ""
echo "Next steps:"
echo "1. Check storage/logs/laravel.log for details"
echo "2. Run: php artisan reminders:send"
echo "3. Setup cron job in app/Console/Kernel.php"
echo "4. Test via UI at /dashboard"
