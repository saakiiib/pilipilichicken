<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\CompanyDetails;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Location;
use App\Models\MenuItem;
use App\Models\PageSeo;
use App\Models\Promotion;
use App\Models\SiteContent;
use App\Models\Subscriber;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use OpenGraph;
use SEOMeta;
use Twitter;

class FrontendController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->get();
        $categories = Category::where('status', 1)->whereNull('parent_id')->orderBy('name')->get();
        $featuredItems = MenuItem::active()->featured()->with('category')->take(6)->get();
        $promotions = Promotion::active()->take(2)->get();
        $locations = Location::active()->take(3)->get();
        $galleryItems = GalleryItem::active()->take(6)->get();
        $testimonials = Testimonial::active()->take(3)->get();
        $homeStory = SiteContent::byKey('home_story');
        $homeCta = SiteContent::byKey('home_cta');

        $this->seo('home');

        return spa('frontend.index', compact(
            'banners', 'categories', 'featuredItems', 'promotions',
            'locations', 'galleryItems', 'testimonials', 'homeStory', 'homeCta'
        ));
    }

    public function about()
    {
        $company = CompanyDetails::first();
        $story = SiteContent::byKey('about_story');
        $locationsCount = Location::where('status', 1)->count();
        $menuCount = MenuItem::where('status', 1)->count();
        $galleryItems = GalleryItem::active()->take(4)->get();

        $this->seo('about');

        return spa('frontend.about', compact('company', 'story', 'locationsCount', 'menuCount', 'galleryItems'));
    }

    public function menu(Request $request)
    {
        $categories = Category::where('status', 1)
            ->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->where('status', 1)])
            ->orderBy('name')
            ->get();

        $activeCategory = $request->input('category');
        $spice = $request->input('spice');

        $query = MenuItem::active()->with('category');
        if ($activeCategory) {
            $category = $categories->firstWhere('slug', $activeCategory);
            $ids = $category ? $category->children->pluck('id')->push($category->id) : collect();
            $query->whereIn('category_id', $ids);
        }
        if ($spice !== null && $spice !== '') {
            $query->where('spice_level', (int) $spice);
        }

        $items = $query->get()->groupBy(fn ($item) => $item->category?->parent?->name ?? $item->category?->name ?? 'Menu');

        $this->seo('menu');

        return spa('frontend.menu', compact('categories', 'items', 'activeCategory', 'spice'));
    }

    public function locations()
    {
        $locations = Location::active()->get();

        $this->seo('locations');

        return spa('frontend.locations', compact('locations'));
    }

    public function locationShow($slug)
    {
        $location = Location::where('slug', $slug)->where('status', 1)->firstOrFail();
        $otherLocations = Location::active()->where('id', '!=', $location->id)->take(3)->get();

        $this->seo('locations', $location->name . ' | Pili Pili Chicken');

        return spa('frontend.location-show', compact('location', 'otherLocations'));
    }

    public function gallery()
    {
        $galleryItems = GalleryItem::active()->get();
        $categories = $galleryItems->pluck('category')->filter()->unique()->values();

        $this->seo('gallery');

        return spa('frontend.gallery', compact('galleryItems', 'categories'));
    }

    public function contact()
    {
        $locations = Location::active()->get();

        $this->seo('contact');

        return spa('frontend.contact', compact('locations'));
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        ContactMessage::create($validated);

        $message = 'Thanks! Your message has landed with us — we usually reply within one working day.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function subscribe(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);

        Subscriber::firstOrCreate(['email' => $request->email]);

        $message = 'You are on the list! Tasty news heading your way.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    private function seo($pageKey = null, $title = null, $description = null, $keywords = null, $image = null)
    {
        $company = CompanyDetails::first();
        $pageSeo = $pageKey ? PageSeo::where('page_key', $pageKey)->first() : null;

        $title = $title ?: ($pageSeo?->meta_title ?: $company?->meta_title);
        $description = $description ?: ($pageSeo?->meta_description ?: $company?->meta_description);
        $keywords = $keywords ?: ($pageSeo?->meta_keywords ?: $company?->meta_keywords);
        $image = $image ?: ($pageSeo?->meta_image ? asset($pageSeo->meta_image) : ($company?->meta_image ? asset('uploads/company/meta/' . $company->meta_image) : null));

        if ($title) {
            SEOMeta::setTitle($title);
            OpenGraph::setTitle($title);
            Twitter::setTitle($title);
        }
        if ($description) {
            SEOMeta::setDescription($description);
            OpenGraph::setDescription($description);
            Twitter::setDescription($description);
        }
        if ($keywords) {
            SEOMeta::setKeywords($keywords);
        }
        if ($image) {
            OpenGraph::addImage($image);
            Twitter::setImage($image);
        }
    }
}
