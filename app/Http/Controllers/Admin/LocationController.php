<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LocationController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $locations = Location::query()->orderBy('sort_order')->orderBy('name');

            return DataTables::of($locations)
                ->addIndexColumn()
                ->addColumn('image', fn ($row) => $row->image_url ? '<img src="' . e($row->image_url) . '" class="img-thumbnail" style="max-width:80px;">' : '-')
                ->addColumn('city', fn ($row) => e($row->city ?? '-'))
                ->addColumn('flagship', fn ($row) => $row->is_flagship ? '<span class="badge bg-warning text-dark">Flagship</span>' : '-')
                ->addColumn('halal', fn ($row) => $row->is_halal ? '<span class="badge bg-success">Halal</span>' : '-')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('location.toggleStatus'), '#locationTable'))
                ->addColumn('action', function ($row) {
                    return '<div class="dropdown"><button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ri-more-fill align-middle"></i></button>'
                        . '<ul class="dropdown-menu dropdown-menu-end">'
                        . '<li><button class="dropdown-item editBtn" rid="' . $row->id . '"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</button></li>'
                        . '<li><a class="dropdown-item" href="' . route('frontend.location.show', $row->slug) . '" target="_blank"><i class="ri-eye-line align-bottom me-2 text-muted"></i> View page</a></li>'
                        . '<li><button class="dropdown-item deleteBtn" data-delete-url="' . route('location.delete', $row->id) . '" data-method="DELETE" data-table="#locationTable"><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete</button></li>'
                        . '</ul></div>';
                })
                ->rawColumns(['image', 'flagship', 'halal', 'status', 'action'])
                ->make(true);
        }

        return spa('admin.location.index');
    }

    private function validated(Request $request, $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|unique:locations,name,' . ($ignoreId ?? 'NULL') . '|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'postcode' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
            'opening_hours' => 'nullable|string',
            'features' => 'nullable|string|max:500',
            'map_embed' => 'nullable|string',
            'map_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
            'is_flagship' => 'nullable|boolean',
            'is_halal' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status');
        $data['is_flagship'] = $request->boolean('is_flagship');
        $data['is_halal'] = $request->boolean('is_halal');
        $data['sort_order'] = (int) $request->input('sort_order', 0);

        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name'], Location::class);
        $data['image'] = $this->resolveImage($request, null, 'location', 1200);
        unset($data['image_url']);

        if (Location::create($data)) {
            return response()->json(['message' => 'Location created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating location.'], 500);
    }

    public function edit($id)
    {
        return response()->json(Location::findOrFail($id));
    }

    public function update(Request $request)
    {
        $location = Location::findOrFail($request->codeid);
        $data = $this->validated($request, $location->id);
        $data['slug'] = $this->uniqueSlug($data['name'], Location::class, $location->id);
        $data['image'] = $this->resolveImage($request, $location, 'location', 1200);
        unset($data['image_url']);

        if ($location->update($data)) {
            return response()->json(['message' => 'Location updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update location.'], 500);
    }

    public function delete($id)
    {
        $location = Location::find($id);
        if (! $location) {
            return response()->json(['message' => 'Location not found.'], 404);
        }
        if ($location->image && str_starts_with($location->image, '/uploads/') && file_exists(public_path($location->image))) {
            @unlink(public_path($location->image));
        }
        $location->delete();

        return response()->json(['message' => 'Location deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $location = Location::find($request->id);
        if (! $location) {
            return response()->json(['message' => 'Location not found'], 404);
        }
        $location->status = $request->status;
        $location->save();

        return response()->json(['message' => 'Location status updated successfully'], 200);
    }
}
