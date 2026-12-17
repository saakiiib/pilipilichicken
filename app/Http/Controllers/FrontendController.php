<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use App\Models\Banner;
use App\Models\Category;
use App\Models\CompanyDetails;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Location;
use App\Models\MenuItem;
use App\Models\Offer;
use App\Models\PageSeo;
use App\Models\Promotion;
use App\Models\SiteContent;
use App\Models\Subscriber;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
        $offers = Offer::active()->take(3)->get();
        $homeStory = SiteContent::byKey('home_story');
        $homeCta = SiteContent::byKey('home_cta');

        $this->seo('home');

        return spa('frontend.index', compact(
            'banners', 'categories', 'featuredItems', 'promotions',
            'locations', 'galleryItems', 'testimonials', 'offers', 'homeStory', 'homeCta'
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
        $search = trim((string) $request->input('search', ''));

        $query = MenuItem::active()->with('category');
        if ($activeCategory) {
            $category = $categories->firstWhere('slug', $activeCategory);
            $ids = $category ? $category->children->pluck('id')->push($category->id) : collect();
            $query->whereIn('category_id', $ids);
        }
        if ($spice !== null && $spice !== '') {
            $query->where('spice_level', (int) $spice);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $items = $query->get()->groupBy(fn ($item) => $item->category?->parent?->name ?? $item->category?->name ?? 'Menu');

        $this->seo('menu');

        return spa('frontend.menu', compact('categories', 'items', 'activeCategory', 'spice', 'search'));
    }

    public function menuItem(MenuItem $menuItem)
    {
        $menuItem->load('category');

        $related = MenuItem::active()->with('category')
            ->when($menuItem->category_id, fn ($q) => $q->where('category_id', $menuItem->category_id))
            ->where('id', '!=', $menuItem->id)
            ->orderBy('sort_order')->take(3)->get();

        $this->seo(null, $menuItem->name . ' | Pili Pili Chicken', $menuItem->description ? strip_tags($menuItem->description) : null);

        return spa('frontend.menu-show', compact('menuItem', 'related'));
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

    public function offers()
    {
        $offers = Offer::active()->get();
        $testimonials = Testimonial::active()->take(3)->get();

        $this->seo('offers', 'Offers & What\'s On | Pili Pili Chicken', 'Pili Pili Chicken deals and what\'s on — limited-time offers, club specials and tasty reasons to drop by.');

        return spa('frontend.offers', compact('offers', 'testimonials'));
    }

    public function franchising()
    {
        $mathQuestion = $this->makeMathQuestion();

        $this->seo('franchising', 'Franchising | Pili Pili Chicken', 'Open your own Pili Pili Chicken — franchising opportunities, training and support from day one.');

        return spa('frontend.franchising', compact('mathQuestion'));
    }

    public function privacy()
    {
        $company = CompanyDetails::first();

        $this->seo('privacy', 'Privacy Policy | Pili Pili Chicken', 'How Pili Pili Chicken handles your personal data — our privacy policy in plain English.');

        return spa('frontend.page', ['title' => 'Privacy Policy', 'body' => $company?->privacy_policy]);
    }

    public function terms()
    {
        $company = CompanyDetails::first();

        $this->seo('terms', 'Terms & Conditions | Pili Pili Chicken', 'Pili Pili Chicken terms and conditions — website use, offers and promotions.');

        return spa('frontend.page', ['title' => 'Terms & Conditions', 'body' => $company?->terms_and_conditions]);
    }

    /**
     * Generate a simple math question for the contact form.
     * The answer is kept only in the server session (never in the page),
     * and is one-time use — regenerated after every submit attempt.
     */
    private function makeMathQuestion(): string
    {
        $op = ['+', '-', '×'][random_int(0, 2)];

        if ($op === '×') {
            $a = random_int(2, 9);
            $b = random_int(2, 9);
            $answer = $a * $b;
        } elseif ($op === '-') {
            $a = random_int(5, 15);
            $b = random_int(2, $a - 1);
            $answer = $a - $b;
        } else {
            $a = random_int(2, 15);
            $b = random_int(2, 15);
            $answer = $a + $b;
        }

        session(['contact_math_answer' => $answer]);

        return "{$a} {$op} {$b}";
    }

    public function contact()
    {
        $locations = Location::active()->get();
        $mathQuestion = $this->makeMathQuestion();

        $this->seo('contact');

        return spa('frontend.contact', compact('locations', 'mathQuestion'));
    }

    public function contactStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
            'math_answer' => 'required|integer',
        ], [
            'math_answer.required' => 'Please answer the quick math question.',
            'math_answer.integer' => 'Please enter a number for the math question.',
        ]);

        // One-time check against the server-side session answer.
        $expected = session('contact_math_answer');
        session()->forget('contact_math_answer');

        if ($expected === null || (int) $validated['math_answer'] !== (int) $expected) {
            $question = $this->makeMathQuestion();
            $error = 'Incorrect answer to the quick math question. Please try again.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => $error,
                    'errors' => ['math_answer' => [$error]],
                    'math_question' => $question,
                ], 422);
            }

            return redirect()->back()->withErrors(['math_answer' => $error])->withInput();
        }

        // Honeypot (checked AFTER the math answer): humans never see/fill
        // this field, bots fill everything. Pretend success, save nothing.
        if (!empty($request->input('url'))) {
            $question = $this->makeMathQuestion();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Thanks! Your message has landed with us — we usually reply within one working day.', 'math_question' => $question]);
            }

            return redirect()->back()->with('success', 'Thanks! Your message has landed with us — we usually reply within one working day.');
        }

        unset($validated['math_answer']);
        $contactMessage = ContactMessage::create($validated);
        $this->sendContactEmail($contactMessage);

        $question = $this->makeMathQuestion();
        $message = 'Thanks! Your message has landed with us — we usually reply within one working day.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message, 'math_question' => $question]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Email the contact message to the company inbox — but only when mail
     * is properly configured in .env (real mailer + host set). Otherwise
     * silently skip: the message is already saved in the database.
     * Never throws — a mail failure must not break the form submission.
     */
    private function sendContactEmail(ContactMessage $message): void
    {
        try {
            $mailer = config('mail.default');

            // Not really configured (defaults): log/array/null mailers or no SMTP host.
            if (! $mailer || in_array($mailer, ['log', 'array', 'null'], true)) {
                return;
            }

            if ($mailer === 'smtp' && empty(config('mail.mailers.smtp.host'))) {
                return;
            }

            $to = config('mail.contact_to');

            if (empty($to) || ! filter_var($to, FILTER_VALIDATE_EMAIL)) {
                return;
            }

            Mail::to($to)->send(new ContactMessageMail($message));
        } catch (\Throwable $e) {
            Log::warning('Contact form email failed: '.$e->getMessage());
        }
    }

    public function newsletterStore(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        Subscriber::firstOrCreate(
            ['email' => $validated['email']],
            ['status' => 1]
        );

        $message = 'You are on the list! Tasty news heading your way.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function subscribe(Request $request)
    {
        return $this->newsletterStore($request);
    }

    private function seo($pageKey = null, $title = null, $description = null, $keywords = null, $image = null)
    {
        $company = CompanyDetails::first();
        $pageSeo = $pageKey ? PageSeo::where('page_key', $pageKey)->first() : null;

        // Admin Page SEO (when filled) wins over the code fallback,
        // which wins over the global company defaults.
        $title = $pageSeo?->meta_title ?: $title ?: $company?->meta_title;

        $description = $pageSeo?->meta_description ?: $description ?: $company?->meta_description;

        $keywords = $pageSeo?->meta_keywords ?: $keywords ?: $company?->meta_keywords;

        // Social preview image must be a raster image (JPG/PNG) — crawlers ignore SVG like favicon.svg.
        // Resolution order: explicit image passed in > page SEO image > company OG image > built-in 1200x630 default.
        $image = $image
            ?: (($pageSeo?->meta_image && file_exists(public_path($pageSeo->meta_image))) ? asset($pageSeo->meta_image) : null)
            ?: (($company?->meta_image && file_exists(public_path('uploads/company/meta/' . $company->meta_image))) ? asset('uploads/company/meta/' . $company->meta_image) : null)
            ?: asset('og-image.jpg');

        OpenGraph::setUrl(url()->current());
        OpenGraph::setSiteName($company?->company_name ?: 'Pili Pili Chicken');
        Twitter::setType('summary_large_image');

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
