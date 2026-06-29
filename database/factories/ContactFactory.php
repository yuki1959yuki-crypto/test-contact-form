<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;

class ContactFactory extends Factory
{
    public function definition(): array
    {
        $fakerText = \Faker\Factory::create('ja_JP');

        return [
            'category_id' => Category::inRandomOrder()->firstOrFail()->id,
            'first_name' => $fakerText->firstName(),
            'last_name' => $fakerText->lastName(),
            'gender' => $fakerText->randomElement([1, 2, 3]),
            'email' => $fakerText->safeEmail(),
            'tel' => '0' . $fakerText->randomElement([70, 80, 90, 3, 6]) . $fakerText->randomNumber(8, true),
            'address' => $fakerText->prefecture() . $fakerText->city() . $fakerText->streetAddress(),
            'building' => $fakerText->optional()->buildingNumber(),
            'detail' => $fakerText->realText(100),
        ];
    }
}