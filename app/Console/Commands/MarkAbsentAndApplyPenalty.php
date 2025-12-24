<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\LeaveBalance;
use App\Models\User;
use Carbon\Carbon;

class MarkAbsentAndApplyPenalty extends Command
{
    protected $signature = 'attendance:mark-absent';
    protected $description = 'Marks users absent if they have not checked in and apply penalty';

    public function handle()
    {
        $today = Carbon::today()->toDateString();

        $users = User::all();

        foreach ($users as $user) {
            $hasAttendance = Attendance::where('user_id', $user->id)
                ->where('date', $today)
                ->exists();

            $hasApprovedLeave = Leave::where('user_id', $user->id)
                ->where('status', 'Approved')
                ->whereDate('from_date', '<=', $today)
                ->whereDate('to_date', '>=', $today)
                ->exists();

            if (!$hasAttendance && !$hasApprovedLeave) {
                Attendance::create([
                    'user_id' => $user->id,
                    'date' => $today,
                    'status' => 'Absent',
                ]);

                $leaveBalance = LeaveBalance::where('user_id', $user->id)->first();
                if ($leaveBalance) {
                    $leaveBalance->balance = max(0, $leaveBalance->balance - 0.25);
                    $leaveBalance->save();
                }

                $this->info("Marked user ID {$user->id} absent and deducted 0.25 leave.");
            }
        }

        $this->info('Absent marking and penalty applied.');
    }
}
