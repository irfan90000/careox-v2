<?php

namespace Database\Seeders;

use App\Models\Lookup;
use App\Models\Company;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $companyId = Company::updateOrCreate(['name' => 'Alfa Mohuha'])->id;
        $countryId = Lookup::updateOrCreate(['slug' => 'GB'])->id;


        Warehouse::firstOrCreate([
            'name' => 'Ejogga Warehouse',
        ], [
            'company_id' => $companyId,
            'name' => 'Ejogga Warehouse',
            'address_1' => 'London Mill',
            'address_2' => 'Ashbourne Road',
            'city' => 'Leek',
            'state' => 'Staffordshire',
            'postcode' => 'ST13 5LB',
            'country' => $countryId,
            'phone' => '01618187659'
        ]);
        Warehouse::firstOrCreate([
            'name' => 'Enterprise Foods Ltd',
        ], [
            'company_id' => $companyId,
            'name' => 'Enterprise Foods Ltd',
            'address_1' => 'Unit 1, Arrow Trading Estate',
            'address_2' => 'Corporation Road',
            'city' => 'Audenshaw',
            'state' => 'Manchester',
            'postcode' => 'M34 5LR',
            'country' => $countryId,
            'phone' => '01355 611076'
        ]);
        Warehouse::firstOrCreate([
            'name' => 'Bacup',
        ], [
            'company_id' => $companyId,
            'name' => 'Bacup',
            'address_1' => 'Unit 2, Arrow Trading Estate',
            'address_2' => 'Corporation Road',
            'city' => 'London',
            'state' => 'Manchester',
            'postcode' => 'M34 5LR',
            'country' => $countryId,
            'phone' => '06375 611076'
        ]);
    }
}
