<?php

namespace App\Livewire\Frontend;

use App\Models\Gallery;
use App\Models\Image;
use App\Models\Impact as ImpactModel;
use App\Models\Partner;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Our Impact')]
class Impact extends Component
{
    public function render()
    {
        $impacts = ImpactModel::where('status', 'Active')->latest()->get();
        if ($impacts->isEmpty()) {
            $impacts = ImpactModel::latest()->get();
        }

        $gallery = Image::ordered()->take(9)->get();
        if ($gallery->isEmpty()) {
            $gallery = Gallery::latest()->take(9)->get();
        }

        return view('frontend.impact', [
            'impacts' => $impacts,
            'gallery' => $gallery,
            'partners' => Partner::oldest()->get(),
        ]);
    }
}
