<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nfps', function (Blueprint $table) {
            $table->string('website')->nullable()->after('name');
            $table->index('website');
        });
    }

    public function down(): void
    {
        Schema::table('nfps', function (Blueprint $table) {
            $table->dropIndex(['website']);
            $table->dropColumn('website');
        });
    }
};
