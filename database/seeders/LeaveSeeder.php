<?php
namespace Database\Seeders;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Database\Seeder;
class LeaveSeeder extends Seeder{
public function run()
{
    $user = User::where('role', 'employee')->first();

    Leave::create([
        'user_id' => $user->id,
        'type' => 'Sick',
        'from_date' => now()->subDays(3)->format('Y-m-d'),
        'to_date' => now()->subDay()->format('Y-m-d'),
        'reason' => 'Flu and fever',
        'status' => 'Pending',
    ]);
}
}