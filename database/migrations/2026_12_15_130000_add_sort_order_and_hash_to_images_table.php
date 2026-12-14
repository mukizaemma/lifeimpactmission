<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('images', function (Blueprint $table) {
            if (! Schema::hasColumn('images', 'sort_order')) {
                $table->integer('sort_order')->default(0)->index();
            }
            if (! Schema::hasColumn('images', 'hash')) {
                $table->string('hash', 64)->nullable()->index();
            }
        });

        // Newest uploads first, as they appear today.
        $position = 0;
        foreach (DB::table('images')->orderByDesc('created_at')->orderByDesc('id')->get(['id', 'image']) as $row) {
            $hash = null;
            $path = 'images/gallery/' . ltrim((string) $row->image, '/');
            if ($row->image && Storage::disk('public')->exists($path)) {
                $hash = md5_file(Storage::disk('public')->path($path)) ?: null;
            }
            DB::table('images')->where('id', $row->id)->update([
                'sort_order' => ++$position,
                'hash' => $hash,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn(['sort_order', 'hash']);
        });
    }
};
