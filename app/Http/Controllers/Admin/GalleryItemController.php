<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class GalleryItemController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $items = GalleryItem::query()->orderBy('sort_order')->orderByDesc('id');

            return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('image', fn ($row) => $row->image_url ? '<img src="' . e($row->image_url) . '" class="img-thumbnail" style="max-width:80px;">' : '-')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('gallery.toggleStatus'), '#galleryTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('gallery.delete', $row->id), '#galleryTable'))
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }

        return spa('admin.gallery.index');
    }

    private function validated(Request $request, bool $creating): array
    {
        $imageRequired = $creating && ! $request->filled('image_url');

        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status');
        $data['sort_order'] = (int) $request->input('sort_order', 0);

        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = $this->resolveImage($request, null, 'gallery', 1200);
        unset($data['image_url']);

        if (GalleryItem::create($data)) {
            return response()->json(['message' => 'Gallery item created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating gallery item.'], 500);
    }

    public function edit($id)
    {
        return response()->json(GalleryItem::findOrFail($id));
    }

    public function update(Request $request)
    {
        $item = GalleryItem::findOrFail($request->codeid);
        $data = $this->validated($request, false);
        $data['image'] = $this->resolveImage($request, $item, 'gallery', 1200);
        unset($data['image_url']);

        if ($item->update($data)) {
            return response()->json(['message' => 'Gallery item updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update gallery item.'], 500);
    }

    public function delete($id)
    {
        $item = GalleryItem::find($id);
        if (! $item) {
            return response()->json(['message' => 'Gallery item not found.'], 404);
        }
        if ($item->image && str_starts_with($item->image, '/uploads/') && file_exists(public_path($item->image))) {
            @unlink(public_path($item->image));
        }
        $item->delete();

        return response()->json(['message' => 'Gallery item deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $item = GalleryItem::find($request->id);
        if (! $item) {
            return response()->json(['message' => 'Gallery item not found'], 404);
        }
        $item->status = $request->status;
        $item->save();

        return response()->json(['message' => 'Gallery item status updated successfully'], 200);
    }
}
