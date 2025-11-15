<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Product;

class FavoriteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('favorites')->truncate();
        $userIds = User::pluck('id');
        $productIds = Product::pluck('id');
        if ($userIds->isEmpty() || $productIds->isEmpty()) {
            return;
        }
        $favorites = [];
        $combinations = [];
        for ($i = 0; $i < 20; $i++) {
            $userId = $userIds->random();
            $productId = $productIds->random();
            $combo = $userId . '-' . $productId;
            if (isset($combinations[$combo])) {
                continue;
            }
            $favorites[] = [
                'user_id' => $userId,
                'product_id' => $productId,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $combinations[$combo] = true;
        }
        DB::table('favorites')->insert($favorites);
    }
}
