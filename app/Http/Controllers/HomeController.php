<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Location;
use App\Models\MenuItem;
use App\Models\Offer;
use App\Models\Promotion;
use App\Models\Subscriber;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function dashboard()
    {
        if (Auth::check()) {
            $user = auth()->user();

            if ($user->user_type == '1') {
                return redirect()->route('admin.dashboard');
            } else if ($user->user_type == '0') {
                return redirect()->route('user.dashboard');
            }
        } else {
            return redirect()->route('login');
        }
    }

    public function adminHome()
    {
        $stats = [
            'banners' => Banner::count(),
            'menuItems' => MenuItem::count(),
            'locations' => Location::count(),
            'gallery' => GalleryItem::count(),
            'offers' => Offer::count(),
            'promotions' => Promotion::count(),
            'testimonials' => Testimonial::count(),
            'messages' => ContactMessage::count(),
            'unreadMessages' => ContactMessage::where('status', 0)->count(),
            'subscribers' => Subscriber::count(),
        ];
        $latestMessages = ContactMessage::latest()->take(5)->get();
        $recentMessages = $latestMessages;
        $latestSubscribers = Subscriber::latest()->take(5)->get();

        return spa('admin.pages.dashboard', compact('stats', 'latestMessages', 'recentMessages', 'latestSubscribers'));
    }

    public function userHome()
    {
        return 'user';
    }
}
