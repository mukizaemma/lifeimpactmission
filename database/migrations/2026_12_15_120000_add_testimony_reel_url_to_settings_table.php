<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('settings', 'testimony_reel_url')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('testimony_reel_url', 500)->nullable();
            });
        }

        DB::table('settings')
            ->whereNull('testimony_reel_url')
            ->update(['testimony_reel_url' => 'https://www.instagram.com/reel/DYsPI45Ilqv/']);
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('testimony_reel_url');
        });
    }
};
