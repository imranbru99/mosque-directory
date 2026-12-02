<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjid_rows', function (Blueprint $table) {
            $table->id();
            $table->string('masjid_name');
            $table->string('imam_name');
            $table->string('jumuah_time');
            $table->string('phone_no');
            $table->string('city_name');
            $table->boolean('active')->default(false);
            $table->date('updated_on')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masjid_rows');
    }
};
