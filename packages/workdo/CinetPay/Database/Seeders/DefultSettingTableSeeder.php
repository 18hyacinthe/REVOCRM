<?php

namespace Modules\CinetPay\Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DefultSettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $currencys = [
            ['West African CFA franc','XOF','CFA'],
            ['Congolese Franc','CDF','CDF'],
            ['Comorian Franc','KMF','KMF'],
            ['Guinea','GNF','GNF'],
        ];

        foreach ($currencys as  $currency) {
            $ckeck = Currency::where('code',$currency[1])->first();
            if(empty($ckeck))
            {
                $currency_data       = new Currency();
                $currency_data->name = $currency[0];
                $currency_data->code = $currency[1];
                $currency_data->symbol = $currency[2];
                $currency_data->timestamps = false;
                $currency_data->save();
            }
        }
    }
}
