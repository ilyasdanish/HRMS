<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Str;

class AssignUserUuids extends Command
{
    protected $signature = 'users:assign-uuids';
    protected $description = 'Assign UUIDs to existing users';

    public function handle()
    {
        $users = User::whereNull('uuid')->get();

        foreach ($users as $user) {
            $user->uuid = Str::uuid();
            $this->info('UUIDs for User:' . $user->name);
            $user->save();
        }

        $this->info('UUIDs have been assigned to all existing users.');
    }
}
