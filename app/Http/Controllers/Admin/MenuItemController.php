<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class MenuItemController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $items = MenuItem::with('category')->orderBy('sort_order')->orderBy('name');

            return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('image', fn ($row) => $row->image_url ? '<img src="' . e($row->image_url) . '" class="img-thumbnail" style="max-width:80px;">' : '-')
                ->addColumn('category', fn ($row) => $row->category?->name ?? '-')
                ->addColumn('spice', fn ($row) => str_repeat('🌶 ', (int) $row->spice_level) . '(' . $row->spice_level . '/5) ' . $row->spiceLabel())
                ->addColumn('featured', fn ($row) => $row->is_featured ? '<span class="badge bg-warning text-dark">Featured</span>' : '-')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('menuItem.toggleStatus'), '#menuItemTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('menuItem.delete', $row->id), '#menuItemTable'))
                ->rawColumns(['image', 'category', 'featured', 'status', 'action'])
                ->make(true);
        }

        $categories = Category::where('status', 1)->with('parent')->orderBy('name')->get();

        return spa('admin.menu-item.index', compact('categories'));
    }

    private function validated(Request $request, $ignoreId = null): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|unique:menu_items,name,' . ($ignoreId ?? 'NULL') . '|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'spice_level' => 'nullable|integer|min:0|max:5',
            'badge' => 'nullable|string|max:255',
            'allergens' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['spice_level'] = (int) $request->input('spice_level', 1);

        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name'], MenuItem::class);
        $data['image'] = $this->resolveImage($request, null, 'menu-item', 1000);
        unset($data['image_url']);

        if (MenuItem::create($data)) {
            return response()->json(['message' => 'Menu item created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating menu item.'], 500);
    }

    public function edit($id)
    {
        return response()->json(MenuItem::findOrFail($id));
    }

    public function update(Request $request)
    {
        $item = MenuItem::findOrFail($request->codeid);
        $data = $this->validated($request, $item->id);
        $data['slug'] = $this->uniqueSlug($data['name'], MenuItem::class, $item->id);
        $data['image'] = $this->resolveImage($request, $item, 'menu-item', 1000);
        unset($data['image_url']);

        if ($item->update($data)) {
            return response()->json(['message' => 'Menu item updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update menu item.'], 500);
    }

    public function delete($id)
    {
        $item = MenuItem::find($id);
        if (! $item) {
            return response()->json(['message' => 'Menu item not found.'], 404);
        }
        if ($item->image && str_starts_with($item->image, '/uploads/') && file_exists(public_path($item->image))) {
            @unlink(public_path($item->image));
        }
        $item->delete();

        return response()->json(['message' => 'Menu item deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $item = MenuItem::find($request->id);
        if (! $item) {
            return response()->json(['message' => 'Menu item not found'], 404);
        }
        $item->status = $request->status;
        $item->save();

        return response()->json(['message' => 'Menu item status updated successfully'], 200);
    }
}
