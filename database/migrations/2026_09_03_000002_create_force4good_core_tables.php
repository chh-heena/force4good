<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranks', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('kit_item')->nullable();
            $table->unsignedInteger('hours_required')->default(0);
            $table->unsignedInteger('shares_required')->default(0);
            $table->unsignedTinyInteger('level')->unique();
            $table->timestamps();
        });

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('industry')->nullable();
            $table->unsignedInteger('employee_count')->nullable();
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            $table->string('region', 16)->default('india');
            $table->timestamps();
        });

        Schema::create('nfps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('cause')->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('region', 16)->default('india');
            $table->timestamps();
        });

        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('job_title')->nullable();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->string('linkedin')->nullable();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->foreignId('rank_id')->nullable()->constrained('ranks')->nullOnDelete();
            $table->unsignedInteger('total_hours')->default(0);
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('nfp_id')->nullable()->constrained()->nullOnDelete();
            $table->string('cause')->nullable();
            $table->decimal('hours', 8, 2)->default(0);
            $table->date('activity_date')->nullable();
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('verified')->default(false);
            $table->string('confirmation_letter')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tagged_volunteer_id')->constrained('volunteers')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['activity_id', 'tagged_volunteer_id']);
        });

        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('nfp_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->date('donated_at')->nullable();
            $table->string('receipt')->nullable();
            $table->timestamps();
        });

        Schema::create('shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('platform', 32); // linkedin|instagram|facebook|x|whatsapp|copy
            $table->morphs('shareable');
            $table->timestamps();
        });

        Schema::create('rewards_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('job_title')->nullable();
            $table->string('company')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('status', 32)->default('new'); // new|contacted|converted
            $table->timestamps();
        });

        Schema::create('contact_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->text('message');
            $table->string('type', 64)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_enquiries');
        Schema::dropIfExists('rewards_enquiries');
        Schema::dropIfExists('shares');
        Schema::dropIfExists('donations');
        Schema::dropIfExists('activity_tags');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('volunteers');
        Schema::dropIfExists('nfps');
        Schema::dropIfExists('companies');
        Schema::dropIfExists('ranks');
    }
};
