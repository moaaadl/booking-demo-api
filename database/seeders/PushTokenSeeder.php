<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PushToken;
use App\Models\User;

class PushTokenSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first user (make sure you have users in your table!)
        $user = User::first();

        if ($user) {
            PushToken::create([
                'user_id' => $user->id,
                // This is a fake token format for testing
                'token' => 'ExponentPushToken[dummy_token_12345]', 
                'device_name' => 'Test iPhone',
                'platform' => 'ios',
            ]);

            $this->command->info('Fake push token created for user: ' . $user->email);
        } else {
            $this->command->error('No users found. Please seed users first!');
        }
    }
}