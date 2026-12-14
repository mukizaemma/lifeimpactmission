<?php

use App\Models\Image;
use App\Support\GallerySync;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Photos uploaded to Updates (cover + gallery) also appear in the Image Gallery,
 * as linked rows: the file stays where the post keeps it.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('images', function (Blueprint $table) {
            if (! Schema::hasColumn('images', 'folder')) {
                $table->string('folder', 40)->default('gallery');
            }
            if (! Schema::hasColumn('images', 'news_id')) {
                $table->unsignedBigInteger('news_id')->nullable()->index();
            }
            if (! Schema::hasColumn('images', 'blogimage_id')) {
                $table->unsignedBigInteger('blogimage_id')->nullable()->index();
            }
        });

        // Bring in every existing post photo, then order the whole gallery newest first.
        foreach (\App\Models\News::all() as $post) {
            GallerySync::syncPost($post);
        }

        $position = 0;
        foreach (Image::withTrashed()->orderByDesc('created_at')->orderByDesc('id')->pluck('id') as $id) {
            DB::table('images')->where('id', $id)->update(['sort_order' => ++$position]);
        }
    }

    public function down(): void
    {
        DB::table('images')->whereNotNull('news_id')->delete();

        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn(['folder', 'news_id', 'blogimage_id']);
        });
    }
};
