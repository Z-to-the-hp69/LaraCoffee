<?php

namespace Database\Seeders;

use App\Models\Bank;
use Illuminate\Database\Seeder;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Bank::create([
            "bank_name" => "KBZ Bank",
            "account_number" => "0090012345678901",
            "logo" => "bank-kbz.svg"
        ]);

        Bank::create([
            "bank_name" => "AYA Bank",
            "account_number" => "0012345678901234",
            "logo" => "bank-aya.svg"
        ]);

        Bank::create([
            "bank_name" => "CB Bank",
            "account_number" => "0076543210987654",
            "logo" => "bank-cb.svg"
        ]);

        Bank::create([
            "bank_name" => "UAB Bank",
            "account_number" => "0045678901234567",
            "logo" => "bank-uab.svg"
        ]);
    }
}
