<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role_en');
            $table->string('role_ar');
            $table->string('languages_en')->default('English, Indonesian');
            $table->string('languages_ar')->default('الإنجليزية، الإندونيسية');
            $table->string('photo')->nullable();
            $table->boolean('is_lead')->default(false);
            $table->boolean('is_placeholder')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
