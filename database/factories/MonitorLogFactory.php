<?php

namespace Database\Factories;

use App\Models\MonitorLog;
use App\Models\Website;
use Illuminate\Database\Eloquent\Factories\Factory;

class MonitorLogFactory extends Factory
{
    protected $model = MonitorLog::class;

    public function definition(): array
    {
        $isUp = $this->faker->boolean(80); 

        return [
            'website_id'      => Website::factory(),
            'is_up'           => $isUp,
            'status_code'     => $isUp ? 200 : $this->faker->randomElement([500, 503, 404, null]),
            'error_message'   => $isUp ? null : $this->faker->sentence(),
            'response_time_ms'=> $isUp ? $this->faker->numberBetween(50, 2000) : null,
            'checked_at'      => now(),
        ];
    }

    public function up()
    {
        return $this->state(['is_up' => true, 'error_message' => null, 'status_code' => 200]);
    }

    public function down()
    {
        return $this->state(['is_up' => false, 'status_code' => 503, 'error_message' => 'Connection refused']);
    }
}
