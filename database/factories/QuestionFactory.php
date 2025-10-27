<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['multiple_choice', 'true_false']);

        if ($type === 'multiple_choice') {
            $options = $this->faker->randomElements(['Option A', 'Option B', 'Option C', 'Option D'], 4);
            $correctAnswer = $this->faker->numberBetween(0, 3);
        } else {
            $options = ['True', 'False'];
            $correctAnswer = $this->faker->randomElement(['true', 'false']);
        }

        return [
            'quiz_id' => \App\Models\Quiz::factory(),
            'question_text' => $this->faker->sentence,
            'question_type' => $type,
            'options' => $options,
            'correct_answer' => $correctAnswer,
            'order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
