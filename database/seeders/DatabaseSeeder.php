<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        Task::insert([
            ['title' => 'Review daily schedule', 'status' => 'pending', 'task_date' => $today->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Check customer messages', 'status' => 'completed', 'task_date' => $today->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Prepare sales report', 'status' => 'pending', 'task_date' => $today->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Organize product records', 'status' => 'pending', 'task_date' => $today->copy()->subDay()->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Review inventory list', 'status' => 'completed', 'task_date' => $today->copy()->subDay()->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Update store notices', 'status' => 'pending', 'task_date' => $today->copy()->subDays(2)->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Plan weekly meeting', 'status' => 'pending', 'task_date' => $today->copy()->subDays(2)->toDateString(), 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Archive old documents', 'status' => 'completed', 'task_date' => $today->copy()->addDay()->toDateString(), 'created_at' => now(), 'updated_at' => now()],
        ]);

        User::create([
            'username' => 'developer',
            'full_name' => 'WILDUARD RAPHAEL SEDIÑO',
            'email' => 'developer@example.com',
        ]);
    }
}
