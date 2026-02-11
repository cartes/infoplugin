<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserToken;
use Illuminate\Support\Str;

class UserTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@infopress.com')->first();
        
        if ($admin) {
            // Create a static token for development testing
            // Real application would generate random string
            $devToken = 'test-token-12345';
            
            UserToken::create([
                'user_id' => $admin->id,
                'name' => 'WordPress Plugin Dev',
                'token' => hash('sha256', $devToken),
                'is_active' => true,
            ]);
            
            $this->command->info("Created Dev Token: $devToken");
        }
    }
}
