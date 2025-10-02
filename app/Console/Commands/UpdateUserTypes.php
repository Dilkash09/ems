<?php
// app/Console/Commands/UpdateUserTypes.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateUserTypes extends Command
{
    protected $signature = 'users:update-types';
    protected $description = 'Update user types for existing users';

    public function handle()
    {
        // Update organiser users
        $updated = DB::table('users')
            ->whereIn('email', ['organiser1@example.com', 'organiser2@example.com'])
            ->update(['user_type' => 'organiser']);
            
        $this->info("Updated $updated organisers");
        
        // Update all other users to attendees
        $updated = DB::table('users')
            ->whereNotIn('email', ['organiser1@example.com', 'organiser2@example.com'])
            ->whereNull('user_type')
            ->update(['user_type' => 'attendee']);
            
        $this->info("Updated $updated attendees");
        
        $this->info('User types updated successfully!');
    }
}