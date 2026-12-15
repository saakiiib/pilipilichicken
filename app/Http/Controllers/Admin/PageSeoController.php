<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Yajra\DataTables\Facades\DataTables;

class PageSeoController extends Controller
{
    private array $pages = [
        'home'        => 'Home',
        'menu'        => 'Menu',
        'locations'   => 'Locations',
        'about'       => 'About Us',
        'gallery'     => 'Gallery',
        'offers'      => "Offers & What's On",
        'franchising' => 'Franchising',
        'contact'     => 'Contact',
        'privacy'     => 'Privacy Policy',
        'terms'       => 'Terms & Conditions',
    ];

    // Sensible defaults so every page has unique SEO even before editing.
    private array $defaults = [
        'home'        => ['Pili Pili Chicken | Flame-Grilled Peri-Peri Chicken & Burgers', 'Pili Pili Chicken — flame-grilled peri-peri chicken, juicy burgers, wings and loaded fries. Find your nearest restaurant and explore the menu.'],
        'menu'        => ['Menu | Pili Pili Chicken', 'Explore the Pili Pili Chicken menu — flame-grilled chicken, burgers, wings and sides at every spice level, made fresh to order.'],
        'locations'   => ['Locations | Pili Pili Chicken', 'Find your nearest Pili Pili Chicken — addresses, opening hours and directions for every flame-grilled restaurant.'],
        'about'       => ['About Us | Pili Pili Chicken', 'The Pili Pili Chicken story — flame-grilled peri-peri chicken with proper personality, served loud at every restaurant.'],
        'gallery'     => ['Gallery | Pili Pili Chicken', 'A flavour-full look at Pili Pili Chicken — grills, plates and good times from our restaurants.'],
        'offers'      => ["Offers & What's On | Pili Pili Chicken", "Pili Pili Chicken deals and what's on — limited-time offers, club specials and tasty reasons to drop by."],
        'franchising' => ['Franchising | Pili Pili Chicken', 'Open your own Pili Pili Chicken — franchising opportunities, training and support from day one.'],
        'contact'     => ['Contact Us | Pili Pili Chicken', 'Get in touch with Pili Pili Chicken — questions, feedback, catering or franchising enquiries.'],
        'privacy'     => ['Privacy Policy | Pili Pili Chicken', 'How Pili Pili Chicken handles your personal data — our privacy policy in plain English.'],
        'terms'       => ['Terms & Conditions | Pili Pili Chicken', 'Pili Pili Chicken terms and conditions — website use, offers and promotions.'],
    ];

    public function index(Request $request)
    {
        $validKeys = array_keys($this->pages);

        foreach ($this->pages as $key => $label) {
            [$defaultTitle, $defaultDescription] = $this->defaults[$key];

            $record = PageSeo::firstOrCreate(
                ['page_key' => $key],
                [
                    'page_label'       => $label,
                    'meta_title'       => $defaultTitle,
                    'meta_description' => $defaultDescription,
                ]
            );

            // Backfill any empty fields on existing records with defaults.
            $record->page_label = $label;
            if (empty($record->meta_title)) {
                $record->meta_title = $defaultTitle;
            }
            if (empty($record->meta_description)) {
                $record->meta_description = $defaultDescription;
            }
            $record->save();
        }

        PageSeo::whereNotIn('page_key', $validKeys)->delete();

        if ($request->ajax()) {
            return DataTables::of(PageSeo::latest()->get())
                ->addIndexColumn()
                ->addColumn('image', fn($row) => $row->meta_image
                    ? '<img src="' . asset($row->meta_image) . '" class="img-thumbnail" style="max-width:80px;">'
                    : '-')
                ->addColumn('action', function ($row) {
                    return '
                        <div class="dropdown">
                            <button class="btn btn-soft-secondary btn-sm" type="button" data-bs-toggle="dropdown">
                                <i class="ri-more-fill align-middle"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <button class="dropdown-item EditBtn" data-id="' . $row->id . '">
                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                    </button>
                                </li>
                            </ul>
                        </div>';
                })
                ->rawColumns(['image', 'action'])
                ->make(true);
        }

        return spa('admin.page-seo.index');
    }

    public function edit($id)
    {
        return response()->json(PageSeo::findOrFail($id));
    }

    public function update(Request $request)
    {
        $request->validate([
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'meta_image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $pageSeo = PageSeo::findOrFail($request->id);
        $data    = $request->only(['meta_title', 'meta_description', 'meta_keywords']);

        if ($request->hasFile('meta_image')) {
            $path = public_path('uploads/page-seo/');
            if (!file_exists($path)) mkdir($path, 0755, true);

            if ($pageSeo->meta_image && file_exists(public_path($pageSeo->meta_image))) {
                unlink(public_path($pageSeo->meta_image));
            }

            $name = time() . '.webp';
            Image::make($request->file('meta_image'))
                ->resize(1200, 630, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('webp', 80)
                ->save($path . $name);

            $data['meta_image'] = 'uploads/page-seo/' . $name;
        }

        $pageSeo->update($data);
        return response()->json(['message' => 'Page SEO updated successfully']);
    }
}
