<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PromotionController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $promotions = Promotion::query()->orderBy('sort_order')->orderBy('id');

            return DataTables::of($promotions)
                ->addIndexColumn()
                ->addColumn('image', fn ($row) => $row->image_url ? '<img src="' . e($row->image_url) . '" class="img-thumbnail" style="max-width:80px;">' : '-')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('promotion.toggleStatus'), '#promotionTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('promotion.delete', $row->id), '#promotionTable'))
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }

        return spa('admin.promotion.index');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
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
        $data['image'] = $this->resolveImage($request, null, 'promotion', 1200);
        unset($data['image_url']);

        if (Promotion::create($data)) {
            return response()->json(['message' => 'Promotion created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating promotion.'], 500);
    }

    public function edit($id)
    {
        return response()->json(Promotion::findOrFail($id));
    }

    public function update(Request $request)
    {
        $promotion = Promotion::findOrFail($request->codeid);
        $data = $this->validated($request);
        $data['image'] = $this->resolveImage($request, $promotion, 'promotion', 1200);
        unset($data['image_url']);

        if ($promotion->update($data)) {
            return response()->json(['message' => 'Promotion updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update promotion.'], 500);
    }

    public function delete($id)
    {
        $promotion = Promotion::find($id);
        if (! $promotion) {
            return response()->json(['message' => 'Promotion not found.'], 404);
        }
        if ($promotion->image && str_starts_with($promotion->image, '/uploads/') && file_exists(public_path($promotion->image))) {
            @unlink(public_path($promotion->image));
        }
        $promotion->delete();

        return response()->json(['message' => 'Promotion deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $promotion = Promotion::find($request->id);
        if (! $promotion) {
            return response()->json(['message' => 'Promotion not found'], 404);
        }
        $promotion->status = $request->status;
        $promotion->save();

        return response()->json(['message' => 'Promotion status updated successfully'], 200);
    }
}
