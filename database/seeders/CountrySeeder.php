<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use PragmaRX\Countries\Package\Countries;
use App\Models\Country;
class CountrySeeder extends Seeder
{

    public function run(): void
    {
     $countries = new Countries();

        foreach ($countries->all() as $country) {
            $name = $country->name->common ?? null;
            $iso2 = $country->cca2 ?? null;
            $dial = optional($country->callingCodes)->first() ?? null;

            if ($name && $iso2 && $dial) {
                Country::updateOrCreate(
                    ['iso2' => $iso2],
                    [
                        'name' => $name,
                        'dial_code' =>  $dial,
                        'flag' => "https://flagcdn.com/48x36/" . strtolower($iso2) . ".png"
                    ]
                );
            }
        }
    }
}
