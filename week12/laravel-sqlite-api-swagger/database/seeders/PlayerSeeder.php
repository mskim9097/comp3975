<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Player;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        Player::insert([
            ['name' => 'Connor McDavid', 'team' => 'Edmonton Oilers'],
            ['name' => 'Leon Draisaitl', 'team' => 'Edmonton Oilers'],
            ['name' => 'Sidney Crosby', 'team' => 'Pittsburgh Penguins'],
            ['name' => 'Alex Ovechkin', 'team' => 'Washington Capitals'],
            ['name' => 'Nathan MacKinnon', 'team' => 'Colorado Avalanche'],
            ['name' => 'Auston Matthews', 'team' => 'Toronto Maple Leafs'],
            ['name' => 'Stephen Curry', 'team' => 'Golden State Warriors'],
            ['name' => 'LeBron James', 'team' => 'Los Angeles Lakers'],
            ['name' => 'Lionel Messi', 'team' => 'Inter Miami'],
            ['name' => 'Cristiano Ronaldo', 'team' => 'Al Nassr'],
        ]);
    }
}