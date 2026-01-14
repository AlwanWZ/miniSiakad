#!/bin/bash

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}================================${NC}"
echo -e "${BLUE}📋 SUBMISSION SYSTEM VERIFICATION${NC}"
echo -e "${BLUE}================================${NC}\n"

# Counter for checks
PASS=0
FAIL=0
WARN=0

# Function to print results
check_pass() {
    echo -e "${GREEN}✅ PASS${NC}: $1"
    ((PASS++))
}

check_fail() {
    echo -e "${RED}❌ FAIL${NC}: $1"
    ((FAIL++))
}

check_warn() {
    echo -e "${YELLOW}⚠️  WARN${NC}: $1"
    ((WARN++))
}

# ============================================
# 1. CHECK FILE STRUCTURE
# ============================================
echo -e "${BLUE}1️⃣  Checking File Structure...${NC}"

if [ -f "app/Http/Controllers/Api/TaskSubmissionApiController.php" ]; then
    check_pass "TaskSubmissionApiController exists"
else
    check_fail "TaskSubmissionApiController NOT FOUND"
fi

if [ -f "resources/views/dosen/submissions/index.blade.php" ]; then
    check_pass "Dosen submissions page exists"
else
    check_fail "Dosen submissions page NOT FOUND"
fi

if [ -f "resources/views/submission-detail.blade.php" ]; then
    check_pass "Student detail page exists"
else
    check_fail "Student detail page NOT FOUND"
fi

if [ -f "app/Models/TaskSubmission.php" ]; then
    check_pass "TaskSubmission model exists"
else
    check_fail "TaskSubmission model NOT FOUND"
fi

echo ""

# ============================================
# 2. CHECK STORAGE DIRECTORIES
# ============================================
echo -e "${BLUE}2️⃣  Checking Storage Setup...${NC}"

if [ -d "storage/app/private" ]; then
    check_pass "Private storage directory exists"
else
    check_warn "Private storage directory NOT FOUND - creating..."
    mkdir -p storage/app/private/task-submissions
    check_pass "Created storage/app/private/task-submissions"
fi

if [ -d "storage/app/private/task-submissions" ]; then
    check_pass "Task submissions directory exists"
else
    mkdir -p storage/app/private/task-submissions
    check_pass "Created task submissions directory"
fi

# Check permissions
if [ -w "storage/app/private/task-submissions" ]; then
    check_pass "Task submissions directory is writable"
else
    check_fail "Task submissions directory is NOT writable - run: chmod -R 775 storage/"
fi

echo ""

# ============================================
# 3. CHECK DATABASE
# ============================================
echo -e "${BLUE}3️⃣  Checking Database...${NC}"

# Check if task_submissions table exists
if php artisan migrate:status 2>/dev/null | grep -q "2024.*create_task_submissions_table"; then
    check_pass "Task submissions migration exists"
else
    check_warn "Task submissions migration status unclear"
fi

echo ""

# ============================================
# 4. CHECK ROUTES
# ============================================
echo -e "${BLUE}4️⃣  Checking Routes...${NC}"

# Check API routes
if grep -q "TaskSubmissionApiController" routes/api.php; then
    check_pass "API routes registered"
    
    # Count submission-related routes
    ROUTE_COUNT=$(grep -c "TaskSubmissionApiController" routes/api.php)
    echo -e "   Found $ROUTE_COUNT TaskSubmissionApiController routes"
else
    check_fail "No TaskSubmissionApiController routes found in routes/api.php"
fi

# Check web routes
if grep -q "dosen.*submissions" routes/web.php; then
    check_pass "Dosen submissions web route registered"
else
    check_warn "Dosen submissions web route not clearly found"
fi

echo ""

# ============================================
# 5. CHECK CONTROLLER METHODS
# ============================================
echo -e "${BLUE}5️⃣  Checking Controller Methods...${NC}"

if grep -q "public function submit" app/Http/Controllers/Api/TaskSubmissionApiController.php; then
    check_pass "submit() method exists"
else
    check_fail "submit() method NOT FOUND"
fi

if grep -q "public function listForDosen" app/Http/Controllers/Api/TaskSubmissionApiController.php; then
    check_pass "listForDosen() method exists"
else
    check_fail "listForDosen() method NOT FOUND"
fi

if grep -q "public function grade" app/Http/Controllers/Api/TaskSubmissionApiController.php; then
    check_pass "grade() method exists"
else
    check_fail "grade() method NOT FOUND"
fi

if grep -q "public function viewSubmissions" app/Http/Controllers/DosenController.php; then
    check_pass "viewSubmissions() method exists in DosenController"
else
    check_fail "viewSubmissions() method NOT FOUND"
fi

echo ""

# ============================================
# 6. CHECK VALIDATIONS IN CODE
# ============================================
echo -e "${BLUE}6️⃣  Checking Code Validations...${NC}"

if grep -q "duplicate.*submission" app/Http/Controllers/Api/TaskSubmissionApiController.php; then
    check_pass "Duplicate submission check found"
else
    check_fail "Duplicate submission check NOT FOUND"
fi

if grep -q "deadline" app/Http/Controllers/Api/TaskSubmissionApiController.php; then
    check_pass "Deadline detection found"
else
    check_fail "Deadline detection NOT FOUND"
fi

if grep -q "role.*student" app/Http/Controllers/Api/TaskSubmissionApiController.php; then
    check_pass "Student role validation found"
else
    check_fail "Student role validation NOT FOUND"
fi

if grep -q "authorization\|Unauthorized" app/Http/Controllers/Api/TaskSubmissionApiController.php; then
    check_pass "Authorization checks found"
else
    check_warn "Authorization checks might be missing"
fi

echo ""

# ============================================
# 7. CHECK FRONTEND CODE
# ============================================
echo -e "${BLUE}7️⃣  Checking Frontend Code...${NC}"

if grep -q "submitTaskFile" resources/views/tasks.blade.php; then
    check_pass "submitTaskFile() function in tasks.blade.php"
else
    check_fail "submitTaskFile() NOT FOUND in tasks.blade.php"
fi

if grep -q "/api/tasks.*submit" resources/views/tasks.blade.php; then
    check_pass "API submit endpoint referenced in tasks.blade.php"
else
    check_fail "API submit endpoint NOT FOUND in tasks.blade.php"
fi

if grep -q "submitGrade" resources/views/dosen/submissions/index.blade.php; then
    check_pass "submitGrade() function in dosen submissions page"
else
    check_fail "submitGrade() NOT FOUND"
fi

echo ""

# ============================================
# 8. CHECK LOGGING
# ============================================
echo -e "${BLUE}8️⃣  Checking Logging Setup...${NC}"

if grep -q "\\Log::" app/Http/Controllers/Api/TaskSubmissionApiController.php; then
    LOGS=$(grep -c "\\Log::" app/Http/Controllers/Api/TaskSubmissionApiController.php)
    check_pass "Logging implemented ($LOGS Log statements found)"
else
    check_warn "Logging not found in controller"
fi

echo ""

# ============================================
# 9. SUMMARY
# ============================================
echo -e "${BLUE}================================${NC}"
echo -e "${BLUE}📊 VERIFICATION SUMMARY${NC}"
echo -e "${BLUE}================================${NC}"
echo -e "${GREEN}✅ PASS: $PASS${NC}"
echo -e "${RED}❌ FAIL: $FAIL${NC}"
echo -e "${YELLOW}⚠️  WARN: $WARN${NC}"

TOTAL=$((PASS + FAIL + WARN))
echo -e "\nTotal Checks: $TOTAL"

if [ $FAIL -eq 0 ]; then
    echo -e "\n${GREEN}🎉 ALL CRITICAL CHECKS PASSED!${NC}"
    echo -e "System is ready for testing.\n"
    
    if [ $WARN -gt 0 ]; then
        echo -e "${YELLOW}⚠️  Note: Some warnings found - please review above.${NC}\n"
    fi
    
    exit 0
else
    echo -e "\n${RED}❌ SOME CHECKS FAILED!${NC}"
    echo -e "Please fix the issues above before proceeding.\n"
    exit 1
fi
