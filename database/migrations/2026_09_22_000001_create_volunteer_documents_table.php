<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('volunteer_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('volunteer_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('status', 16)->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteer_documents');
    }
};