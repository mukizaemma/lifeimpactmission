<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Creates the "first cohort of young mothers graduated" update and marks it
 * as the featured post. Safe to run more than once.
 *
 *   php artisan db:seed --class=GraduationMilestoneSeeder
 *
 * Upload the cover photo and gallery images afterwards from Admin → Updates → Edit.
 */
class GraduationMilestoneSeeder extends Seeder
{
    public function run(): void
    {
        $title = 'Celebrating Hope, Transformation & New Beginnings!';

        $body = <<<'HTML'
<p><strong>On 13th December 2026, Impact Life Mission celebrated the graduation of its first cohort of young mothers in Bugesera</strong>, marking an important milestone in our commitment to empowering vulnerable young mothers and strengthening families.</p>
<p>Beyond sewing skills, the program provided shelter, food, childcare, and a supportive learning environment where these mothers could rebuild their confidence, develop practical skills, and work towards a more independent future for themselves and their children.</p>
<p>Seeing them showcase their creations, receive certificates, and walk away with sewing machines to support their next steps was a powerful reminder of what can happen when communities come together to create opportunities.</p>
<p>We extend our sincere gratitude to our partners, local authorities, volunteers, supporters, and everyone who contributed to making this first cohort possible. Your support is making a meaningful difference.</p>
<h3>There is still more to do</h3>
<p>More than 50 young mothers are currently on the waiting list, hoping for an opportunity to join the next cohort.</p>
<p>We invite organizations, businesses, professionals, and individuals to partner with us through financial support, resources, volunteering, or other meaningful contributions.</p>
<p>Let's work together to create more opportunities, empower more mothers, and build stronger communities.</p>
<blockquote>Every young mother deserves an opportunity to thrive.</blockquote>
HTML;

        $post = News::firstOrNew(['slug' => (string) Str::of($title)->slug()]);
        $post->fill([
            'title' => $title,
            'author' => $post->author ?: 'Impact Life Mission',
            'body' => $body,
            'featured_label' => 'Milestone · First Graduation',
            'event_date' => '2026-12-13',
        ]);
        $post->image = $post->image ?? '';
        $post->makeOnlyFeatured();
        $post->save();
    }
}
