<?php
require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\Staff;
use App\Models\HousekeepingTask;
$non = Staff::where('role','!=','housekeeping')->count();
echo "non-housekeeping staff count: $non\n";
$bad = HousekeepingTask::join('staff','housekeeping_tasks.staff_id','=','staff.id')->where('staff.role','!=','housekeeping')->count();
echo "bad housekeeping tasks: $bad\n";
