<?php

namespace App\Livewire\Admin;

use App\Models\SiteContent as SiteContentModel;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

#[Title('Texts & Images')]
class SiteContent extends AdminComponent
{
    #[Url]
    public string $tab = 'site';

    public function render()
    {
        $groups = config('site_content.groups', []);
        if (! array_key_exists($this->tab, $groups)) {
            $this->tab = array_key_first($groups) ?? 'site';
        }

        return $this->adminView('admin.site-content', [
            'groups' => $groups,
            'values' => SiteContentModel::values(),
        ]);
    }
}
