<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Database\Seeder;

class LeaveSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::where('status', 'active')->get();
        $types = ['annual', 'sick', 'personal', 'maternity', 'paternity'];
        $statuses = ['pending', 'approved', 'approved', 'rejected', 'pending'];

        foreach ($employees as $employee) {
            $count = rand(1, 3);
            for ($i = 0; $i < $count; $i++) {
                $start = now()->subMonths(rand(0, 3))->subDays(rand(0, 30));
                $days = rand(1, 5);
                $status = $statuses[array_rand($statuses)];

                $data = [
                    'employee_id' => $employee->id,
                    'type' => $types[array_rand($types)],
                    'start_date' => $start,
                    'end_date' => $start->copy()->addDays($days),
                    'reason' => fake()->sentence(),
                    'status' => $status,
                ];

                if ($status !== 'pending') {
                    $data['approved_by'] = 1;
                    $data['approved_at'] = now()->subDays(rand(1, 5));
                    if ($status === 'rejected') {
                        $data['rejection_reason'] = 'Insufficient staffing during this period.';
                    }
                }

                LeaveRequest::create($data);
            }
        }

        // One future pending leave
        LeaveRequest::create([
            'employee_id' => $employees->random()->id,
            'type' => 'annual',
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(11),
            'reason' => 'Annual family vacation.',
            'status' => 'pending',
        ]);
    }
}
