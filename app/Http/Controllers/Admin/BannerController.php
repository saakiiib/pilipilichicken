<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BannerController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $banners = Banner::query()->orderBy('sort_order')->orderBy('id');

            return DataTables::of($banners)
                ->addIndexColumn()
                ->addColumn('image', fn ($row) => $row->image_url ? '<img src="' . e($row->image_url) . '" class="img-thumbnail" style="max-width:80px;">' : '-')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('banner.toggleStatus'), '#bannerTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('banner.delete', $row->id), '#bannerTable'))
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }

        return spa('admin.banner.index');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'highlight_text' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string',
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
        $data['image'] = $this->resolveImage($request, null, 'banner', 1200);
        unset($data['image_url']);

        if (Banner::create($data)) {
            return response()->json(['message' => 'Banner created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating banner.'], 500);
    }

    public function edit($id)
    {
        return response()->json(Banner::findOrFail($id));
    }

    public function update(Request $request)
    {
        $data = $this->validated($request);
        $banner = Banner::findOrFail($request->codeid);
        $data['image'] = $this->resolveImage($request, $banner, 'banner', 1200);
        unset($data['image_url']);

        if ($banner->update($data)) {
            return response()->json(['message' => 'Banner updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update banner.'], 500);
    }

    public function delete($id)
    {
        $banner = Banner::find($id);
        if (! $banner) {
            return response()->json(['message' => 'Banner not found.'], 404);
        }
        if ($banner->image && str_starts_with($banner->image, '/uploads/') && file_exists(public_path($banner->image))) {
            @unlink(public_path($banner->image));
        }
        $banner->delete();

        return response()->json(['message' => 'Banner deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $banner = Banner::find($request->id);
        if (! $banner) {
            return response()->json(['message' => 'Banner not found'], 404);
        }
        $banner->status = $request->status;
        $banner->save();

        return response()->json(['message' => 'Banner status updated successfully'], 200);
    }
}
