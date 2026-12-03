<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0331_diary', function (Blueprint $table) {
            $table->id();
            $table->string('attachment_ref');
            $table->boolean('public_flag')->default(false);
            $table->string('next_step');
            $table->text('diary_note')->nullable();
            $table->dateTime('happened_at')->nullable();
            $table->string('severity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0331_diary');
    }
};
