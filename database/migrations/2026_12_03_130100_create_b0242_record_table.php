<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0242_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_code');
            $table->string('site_name');
            $table->unsignedInteger('percent_done')->default(0);
            $table->unsignedInteger('quantity_count')->default(0);
            $table->string('external_ref');
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0242_record');
    }
};
