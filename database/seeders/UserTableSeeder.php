<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Support\Arr;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserTableSeeder extends Seeder
{

  public function run()
  {

    $faker = Faker::create('ar_SA');
    $users = [];
    for ($i = 0; $i < 10; $i++) {
      $users[] = [
        'name'         => $faker->name,
        'phone'        => "51111111$i",
        'email'        => $faker->unique()->email,
        'type' => Arr::random(['client', 'delivery']),
        'password'     => bcrypt(123456),
        'is_blocked'      => rand(0, 1),
        'active'       => rand(0, 1),
      ];
    }

    DB::table('users')->insert($users);
  }
}
