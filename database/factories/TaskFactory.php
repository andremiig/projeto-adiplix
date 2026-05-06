<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return[
        'title' => fake()->sentence(3), //Gera acima de 3 palavras
        'description' => fake()->optional()->sentence(3, true), //optional, pode ser nulo e gera uma frase aleatória com 3 palavras e true para gerar uma string em vez de um array
        'status' => fake()->boolean(),
    ];
    }
}
