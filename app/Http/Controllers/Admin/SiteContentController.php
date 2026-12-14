<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SiteContentController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $items = SiteContent::query()->orderBy('sort_order')->orderBy('key');

            return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('image', fn ($row) => $row->image_url ? '<img src="' . e($row->image_url) . '" class="img-thumbnail" style="max-width:80px;">' : '-')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('siteContent.toggleStatus'), '#siteContentTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('siteContent.delete', $row->id), '#siteContentTable'))
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }

        return spa('admin.site-content.index');
    }

    private function validated(Request $request, $ignoreId = null): array
    {
        $data = $request->validate([
            'key' => 'required|string|max:255|unique:site_contents,key,' . ($ignoreId ?? 'NULL'),
            'label' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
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
        $data = $this->validated($request);
        $data['image'] = $this->resolveImage($request, null, 'site-content', 1200);
        unset($data['image_url']);

        if (SiteContent::create($data)) {
            return response()->json(['message' => 'Content created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating content.'], 500);
    }

    public function edit($id)
    {
        return response()->json(SiteContent::findOrFail($id));
    }

    public function update(Request $request)
    {
        $item = SiteContent::findOrFail($request->codeid);
        $data = $this->validated($request, $item->id);
        $data['image'] = $this->resolveImage($request, $item, 'site-content', 1200);
        unset($data['image_url']);

        if ($item->update($data)) {
            return response()->json(['message' => 'Content updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update content.'], 500);
    }

    public function delete($id)
    {
        $item = SiteContent::find($id);
        if (! $item) {
            return response()->json(['message' => 'Content not found.'], 404);
        }
        if ($item->image && str_starts_with($item->image, '/uploads/') && file_exists(public_path($item->image))) {
            @unlink(public_path($item->image));
        }
        $item->delete();

        return response()->json(['message' => 'Content deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $item = SiteContent::find($request->id);
        if (! $item) {
            return response()->json(['message' => 'Content not found'], 404);
        }
        $item->status = $request->status;
        $item->save();

        return response()->json(['message' => 'Status updated successfully'], 200);
    }
}
