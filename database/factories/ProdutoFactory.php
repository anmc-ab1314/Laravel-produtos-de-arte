<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => $this->faker->words(3, true),
            'preco' => $this->faker->numberBetween(25,150),
            'descricao' => $this->faker->paragraphs(3, true),
            'categoria' => $this->faker->numberBetween(1, 10),
            'image' => null,
        ];
    }
}
