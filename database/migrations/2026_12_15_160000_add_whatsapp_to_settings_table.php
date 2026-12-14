<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Number that receives contact-form messages on WhatsApp (falls back to the main phone). */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('settings', 'whatsapp')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('whatsapp', 30)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('whatsapp');
        });
    }
};
