<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Location;
use App\Models\MenuItem;
use App\Models\Subscriber;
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
            'unreadMessages' => ContactMessage::where('status', 0)->count(),
            'subscribers' => Subscriber::count(),
        ];
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return spa('admin.pages.dashboard', compact('stats', 'recentMessages'));
    }

    public function userHome()
    {
        return 'user';
    }
}
