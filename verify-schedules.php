<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Schedule;

$schedules = Schedule::where('user_id', 13)->get();
echo "Total schedules created: " . $schedules->count() . "\n\n";
foreach($schedules as $s) {
    echo $s->day . " | " . $s->course_name . " | " . $s->start_time . "-" . $s->end_time . "\n";
}
?>
