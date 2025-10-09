<?php

namespace Database\Factories;

use App\Models\DivisionTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

class DivisionTemplateFactory extends Factory
{
    protected $model = DivisionTemplate::class;

    public function definition(): array
    {
        return [
            'country' => 'indonesia',
            'name' => $this->faker->unique()->word(),
            'level' => 1,
            'number_of_club' => $this->faker->numberBetween(4, 30),
        ];
    }
}
