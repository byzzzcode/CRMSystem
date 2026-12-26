<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('vat')->nullable();
            $table->string('street')->nullable();
            $table->string('building_number')->nullable();
            $table->string('flat_number')->nullable();
            $table->string('postcode')->nullable();
            $table->string('city')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'vat',
                'street',
                'building_number',
                'flat_number',
                'postcode',
                'city',
            ]);
        });
    }
};