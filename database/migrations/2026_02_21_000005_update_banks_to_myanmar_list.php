<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        $banks = [
            1 => ['bank_name' => 'KBZ Bank', 'account_number' => '0090012345678901', 'logo' => 'bank-kbz.svg'],
            2 => ['bank_name' => 'AYA Bank', 'account_number' => '0012345678901234', 'logo' => 'bank-aya.svg'],
            3 => ['bank_name' => 'CB Bank', 'account_number' => '0076543210987654', 'logo' => 'bank-cb.svg'],
            4 => ['bank_name' => 'UAB Bank', 'account_number' => '0045678901234567', 'logo' => 'bank-uab.svg'],
        ];

        foreach ($banks as $id => $data) {
            DB::table('banks')->where('id', $id)->update($data);
        }
    }

    public function down()
    {
        $banks = [
            1 => ['bank_name' => 'Mandiri', 'account_number' => '092 7840 1923 7422', 'logo' => 'bank-mandiri.svg'],
            2 => ['bank_name' => 'BRI', 'account_number' => '082 9192 9183 3041', 'logo' => 'bank-bri.svg'],
            3 => ['bank_name' => 'BCA', 'account_number' => '019 8272 8274 1234', 'logo' => 'bank-bca.svg'],
            4 => ['bank_name' => 'BNI', 'account_number' => '076 8291 6371 6279', 'logo' => 'bank-bni.svg'],
        ];

        foreach ($banks as $id => $data) {
            DB::table('banks')->where('id', $id)->update($data);
        }
    }
};
