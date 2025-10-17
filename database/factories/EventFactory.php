<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * 
     * 
   
     * @return array<string, mixed>
     */
      protected $model = Event::class;
    public function definition(): array
    {
        return [
            'title'=>$this->faker->sentence(3),
            'location'=>$this->faker->city,
            'content'=>$this->faker->paragraph,
            'img_path'=>'images/default_event.jpg',
            'EventDate'=>$this->faker->dateTimeBetween('now', '+1 year'),
        ];
    }
}
