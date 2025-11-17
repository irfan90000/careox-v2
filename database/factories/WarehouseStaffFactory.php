<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Warehouse;
use App\Models\WarehouseStaff;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker;
use Illuminate\Support\Facades\Auth;

class WarehouseStaffFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = WarehouseStaff::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'company_id' => 1,
            'warehouse_id' => 1,
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'type' => $this->faker->text(),
            'email' => $this->faker->safeEmail(),
            'phone' => $this->faker->numberBetween(1 ,15),
            'cnic' => $this->faker->numberBetween(1 ,15),
            'status' => false,
        ];
    }
}
