<?php

namespace Database\Factories;

use App\Models\Aluno;
use App\Models\Prova;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prova>
 */
class ProvaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'aluno_id' => Aluno::factory(),
            'data' => fake()->date(),
            'nota_adicional' => fake()->randomFloat(2, 0, 10),
            'nota_recuperacao' => null,
        ];
    }
}
