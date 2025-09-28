<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CheckAdminUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:check-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check admin users in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::all();
        
        $this->info('Total users: ' . $users->count());
        
        if ($users->count() === 0) {
            $this->warn('No users found in database!');
            return;
        }
        
        foreach ($users as $user) {
            $this->line("User: {$user->email} - Role: {$user->role}");
        }
        
        $adminUsers = User::where('role', 'admin')->get();
        $this->info('Admin users: ' . $adminUsers->count());
    }
}
