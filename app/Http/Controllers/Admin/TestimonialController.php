<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TestimonialController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $testimonials = Testimonial::query()->orderBy('sort_order')->orderByDesc('id');

            return DataTables::of($testimonials)
                ->addIndexColumn()
                ->addColumn('image', fn ($row) => $row->image_url ? '<img src="' . e($row->image_url) . '" class="img-thumbnail" style="max-width:80px;">' : '-')
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('testimonial.toggleStatus'), '#testimonialTable'))
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('testimonial.delete', $row->id), '#testimonialTable'))
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }

        return spa('admin.testimonial.index');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'author_name' => 'required|string|max:255',
            'author_role' => 'nullable|string|max:255',
            'quote' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'image_url' => 'nullable|url|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status');
        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['rating'] = (int) $request->input('rating', 5);

        return $data;
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $this->resolveImage($request, null, 'testimonial', 600);
        unset($data['image_url']);

        if (Testimonial::create($data)) {
            return response()->json(['message' => 'Testimonial created successfully!'], 200);
        }

        return response()->json(['message' => 'Server error while creating testimonial.'], 500);
    }

    public function edit($id)
    {
        return response()->json(Testimonial::findOrFail($id));
    }

    public function update(Request $request)
    {
        $testimonial = Testimonial::findOrFail($request->codeid);
        $data = $this->validated($request);
        $data['image'] = $this->resolveImage($request, $testimonial, 'testimonial', 600);
        unset($data['image_url']);

        if ($testimonial->update($data)) {
            return response()->json(['message' => 'Testimonial updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update testimonial.'], 500);
    }

    public function delete($id)
    {
        $testimonial = Testimonial::find($id);
        if (! $testimonial) {
            return response()->json(['message' => 'Testimonial not found.'], 404);
        }
        if ($testimonial->image && str_starts_with($testimonial->image, '/uploads/') && file_exists(public_path($testimonial->image))) {
            @unlink(public_path($testimonial->image));
        }
        $testimonial->delete();

        return response()->json(['message' => 'Testimonial deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $testimonial = Testimonial::find($request->id);
        if (! $testimonial) {
            return response()->json(['message' => 'Testimonial not found'], 404);
        }
        $testimonial->status = $request->status;
        $testimonial->save();

        return response()->json(['message' => 'Testimonial status updated successfully'], 200);
    }
}
