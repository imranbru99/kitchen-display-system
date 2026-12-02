<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0084_record', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no');
            $table->string('course_name');
            $table->dateTime('fired_at')->nullable();
            $table->string('table_code');
            $table->string('reference_code');
            $table->unsignedInteger('quantity_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0084_record');
    }
};
