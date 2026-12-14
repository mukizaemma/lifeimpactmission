<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (! Schema::hasColumn('news', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('image');
            }
            if (! Schema::hasColumn('news', 'featured_label')) {
                $table->string('featured_label', 60)->nullable()->after('is_featured');
            }
            if (! Schema::hasColumn('news', 'event_date')) {
                $table->date('event_date')->nullable()->after('featured_label');
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['is_featured', 'featured_label', 'event_date']);
        });
    }
};
