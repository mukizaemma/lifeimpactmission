<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\StoresOptimizedImages;
use App\Models\SiteContent;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class SiteContentController extends Controller
{
    use StoresOptimizedImages;

    public function update(Request $request, string $group)
    {
        $definition = config("site_content.groups.{$group}");
        abort_unless(is_array($definition), 404);

        $fields = $definition['fields'] ?? [];
        $rules = [];
        foreach ($fields as $key => $field) {
            $input = $this->inputName($key);
            $rules[$input] = match ($field['type'] ?? 'text') {
                'image' => app(ImageUploadService::class)->validationRules(false, false),
                'url' => ['nullable', 'url', 'max:500'],
                'textarea' => ['nullable', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:500'],
            };
        }
        $request->validate($rules, [], collect($fields)->mapWithKeys(
            fn ($f, $k) => [$this->inputName($k) => $f['label']]
        )->all());

        try {
            foreach ($fields as $key => $field) {
                $input = $this->inputName($key);
                $record = SiteContent::firstOrNew(['key' => $key]);

                if (($field['type'] ?? 'text') === 'image') {
                    if ($request->boolean($input . '_remove') && $record->value) {
                        Storage::disk('public')->delete('images/content/' . $record->value);
                        $record->value = null;
                    }
                    if ($request->hasFile($input)) {
                        $record->value = $this->storeOptimizedImage($request->file($input), 'images/content', false, $record->value);
                    }
                } else {
                    $value = trim((string) $request->input($input, ''));
                    // Saving the default text (or nothing) keeps following the default.
                    $record->value = ($value === '' || $value === ($field['default'] ?? '')) ? null : $value;
                }

                if ($record->value === null) {
                    if ($record->exists) {
                        $record->delete();
                    }
                    continue;
                }
                $record->save();
            }
        } catch (InvalidArgumentException $e) {
            return redirect()->route('siteContent', ['tab' => $group])->withInput()->with('error', $e->getMessage());
        }

        SiteContent::flush();

        return redirect()->route('siteContent', ['tab' => $group])
            ->with('success', ($definition['label'] ?? 'Content') . ' has been saved.');
    }

    private function inputName(string $key): string
    {
        return str_replace('.', '__', $key);
    }
}
