<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group_name')->default('Kas Anak Magang');
            $table->string('bank_name')->default('BCA');
            $table->string('account_number')->default('1234567890');
            $table->string('account_holder')->default('Nama Pemilik Rekening');
            $table->integer('default_amount')->default(50000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
