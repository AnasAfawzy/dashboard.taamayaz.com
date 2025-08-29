<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            $table->string('main_title_en')->nullable();
            $table->string('main_title_ar')->nullable();
            $table->string('main_description_en')->nullable();
            $table->string('main_description_ar')->nullable();
            $table->string('title_one_en')->nullable();
            $table->string('title_one_ar')->nullable();
            $table->string('description_one_ar')->nullable();
            $table->string('description_one_en')->nullable();
            $table->string('title_two_en')->nullable();
            $table->string('title_two_ar')->nullable();
            $table->string('description_two_en')->nullable();
            $table->string('description_two_ar')->nullable();
            $table->string('title_three_ar')->nullable();
            $table->string('title_three_en')->nullable();
            $table->string('description_three_en')->nullable();
            $table->string('description_three_ar')->nullable();
            $table->string('title_four_ar')->nullable();
            $table->string('title_four_en')->nullable();
            $table->string('description_four_ar')->nullable();
            $table->string('description_four_en')->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_us');
    }
};
