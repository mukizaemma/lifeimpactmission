<?php

namespace App\Livewire\Frontend;

use App\Models\Background;
use App\Models\News;
use App\Models\Program;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Updates')]
class Updates extends Component
{
    use WithPagination;

    public function render()
    {
        $news = News::latest()->paginate(20);

        return view('frontend.blogs', [
            'news' => $news,
            // Works on every Livewire version (getPage() is missing on older ones).
            'spotlight' => $news->onFirstPage() ? News::spotlight() : null,
            'programs' => Program::latest()->get(),
            'about' => Background::first(),
        ]);
    }
}