<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('volunteer_gallery', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });

        Schema::create('volunteer_gallery_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_gallery_id')->constrained('volunteer_gallery')->cascadeOnDelete();
            $table->foreignId('volunteer_id')->constrained('volunteers')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['volunteer_gallery_id', 'volunteer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteer_gallery_tag');
        Schema::dropIfExists('volunteer_gallery');
    }
};
