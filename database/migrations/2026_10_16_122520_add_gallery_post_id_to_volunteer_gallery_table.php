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
        Schema::table('volunteer_gallery', function (Blueprint $table) {
            $table->string('gallery_post_id')->nullable()->after('volunteer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('volunteer_gallery', function (Blueprint $table) {
            $table->dropColumn('gallery_post_id');
        });
    }
};
