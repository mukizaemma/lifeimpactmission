<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\StoresOptimizedImages;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Gallery;
use App\Models\Branch;
use App\Models\Image;
use App\Models\Program;
use InvalidArgumentException;

class GalleryController extends Controller
{
    use StoresOptimizedImages;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $images = Image::latest()->get();
        $programs = Program::latest()->get();
        return view('admin.gallery', ['images'=>$images,'programs'=>$programs]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Upload one or many gallery images. Exact duplicates of images already
     * in the gallery are skipped. New images go to the top of the gallery.
     */
    public function store(Request $request)
    {
        $rules = app(ImageUploadService::class)->validationRules(true, false);
        $request->validate([
            'images' => ['nullable', 'array'],
            'images.*' => $rules,
            'image' => $rules,
            'program_id' => ['nullable', 'integer'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $files = $request->file('images', []);
        if ($request->hasFile('image')) {
            $files[] = $request->file('image');
        }

        if (empty($files)) {
            return redirect()->back()->withInput()->with('error', 'Please choose at least one image to upload.');
        }

        $added = 0;
        $skipped = 0;
        $failed = [];
        // Reverse so the first selected file ends up first in the gallery.
        foreach (array_reverse($files) as $file) {
            try {
                $filename = $this->storeOptimizedImage($file, 'images/gallery');
            } catch (InvalidArgumentException $e) {
                $failed[] = $file->getClientOriginalName() . ': ' . $e->getMessage();
                continue;
            }

            $path = 'images/gallery/' . ltrim($filename, '/');
            $hash = Storage::disk('public')->exists($path) ? md5_file(Storage::disk('public')->path($path)) : null;

            if ($hash && Image::where('hash', $hash)->exists()) {
                Storage::disk('public')->delete($path);
                $skipped++;
                continue;
            }

            Image::create([
                'image' => $filename,
                'caption' => $request->input('caption'),
                'program_id' => $request->input('program_id') ?: null,
                'hash' => $hash,
                'sort_order' => Image::topPosition(),
            ]);
            $added++;
        }

        $message = $added === 1 ? '1 image has been added to the gallery.' : "{$added} images have been added to the gallery.";
        if ($skipped) {
            $message .= " {$skipped} duplicate" . ($skipped === 1 ? ' was skipped because it is' : 's were skipped because they are') . ' already in the gallery.';
        }

        if ($failed) {
            $message = ($added ? $message . ' ' : '') . count($failed) . ' could not be uploaded — ' . implode(' | ', array_reverse($failed));

            return redirect()->route('images')->with($added ? 'warning' : 'error', $message);
        }

        return redirect()->route('images')->with($added ? 'success' : 'warning', $added ? $message : 'Nothing was added: the selected images are already in the gallery.');
    }

    /**
     * Save the drag & drop order (array of image ids, top first).
     */
    public function reorder(Request $request)
    {
        $ids = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ])['ids'];

        foreach (array_values($ids) as $position => $id) {
            Image::whereKey($id)->update(['sort_order' => $position + 1]);
        }

        return response()->json(['ok' => true, 'message' => 'Gallery order saved.']);
    }

    /**
     * Delete every extra copy of a duplicated image, keeping the one highest in the gallery.
     */
    public function removeDuplicates()
    {
        $removed = 0;
        foreach (Image::duplicateGroups() as $group) {
            foreach ($group->slice(1) as $copy) {
                $this->deleteImage($copy, $group->first()->image);
                $removed++;
            }
        }

        return redirect()->route('images')->with(
            $removed ? 'success' : 'info',
            $removed ? "{$removed} duplicate image" . ($removed === 1 ? ' has' : 's have') . ' been removed.' : 'No duplicate images were found.'
        );
    }

    private function deleteImage(Image $image, ?string $keepFile = null): void
    {
        if ($image->image && $image->image !== $keepFile) {
            Storage::disk('public')->delete('images/gallery/' . ltrim($image->image, '/'));
        }
        $image->delete();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Image::find($id);
        return view('admin.galleryUpdate', ['data'=>$data]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'image' => app(ImageUploadService::class)->validationRules(true, false),
        ]);

        $data = Image::find($id);

        if(!$data){
            return back()->with('error','Image not found');
        }

        $data->caption = $request->input('caption');
        $data->program_id = $request->input('program_id') ?: null;

        try {
            if ($request->hasFile('image')) {
                $data->image = $this->storeOptimizedImage(
                    $request->file('image'),
                    'images/gallery',
                    true,
                    $data->image
                );
                $path = 'images/gallery/' . ltrim($data->image, '/');
                $data->hash = Storage::disk('public')->exists($path) ? md5_file(Storage::disk('public')->path($path)) : null;
            }
        } catch (InvalidArgumentException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $data->save();

        return redirect()->route('images')->with('success','Image has been updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $image = Image::findOrFail($id);
        // Another record may point at the same file (old duplicates); keep the file then.
        $shared = Image::where('image', $image->image)->whereKeyNot($image->id)->exists();
        $this->deleteImage($image, $shared ? $image->image : null);

        return redirect()->back()->with('success', 'Image has been deleted');
    }
}
