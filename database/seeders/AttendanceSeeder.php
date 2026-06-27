<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::where('status', 'active')->get();
        $today = now();
        $statuses = ['present', 'present', 'present', 'present', 'present', 'present', 'present', 'late', 'absent', 'half_day'];

        for ($i = 20; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            if ($date->isSaturday() || $date->isSunday()) continue;

            foreach ($employees as $employee) {
                $status = $statuses[array_rand($statuses)];
                $clockIn = match ($status) {
                    'present' => '08:' . str_pad((string) rand(0, 30), 2, '0', STR_PAD_LEFT) . ':00',
                    'late' => '09:' . str_pad((string) rand(0, 45), 2, '0', STR_PAD_LEFT) . ':00',
                    default => null,
                };
                $clockOut = $status === 'present' || $status === 'late'
                    ? '17:' . str_pad((string) rand(0, 30), 2, '0', STR_PAD_LEFT) . ':00'
                    : null;

                AttendanceRecord::create([
                    'employee_id' => $employee->id,
                    'date' => $date,
                    'clock_in' => $clockIn,
                    'clock_out' => $clockOut,
                    'status' => $status,
                ]);
            }
        }
    }
}
