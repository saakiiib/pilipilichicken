@extends('admin.pages.master')
@section('title', 'Dashboard')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Pili Pili Chicken Dashboard</h4>
        </div>
    </div>
</div>

<div class="row">
    @php
        $cards = [
            ['label' => 'Banners', 'value' => $stats['banners'] ?? 0, 'icon' => 'ri-image-line', 'route' => 'banner.index', 'color' => 'danger'],
            ['label' => 'Menu Items', 'value' => $stats['menuItems'] ?? 0, 'icon' => 'ri-restaurant-line', 'route' => 'menuItem.index', 'color' => 'warning'],
            ['label' => 'Locations', 'value' => $stats['locations'] ?? 0, 'icon' => 'ri-map-pin-line', 'route' => 'location.index', 'color' => 'success'],
            ['label' => 'Gallery Photos', 'value' => $stats['gallery'] ?? 0, 'icon' => 'ri-gallery-line', 'route' => 'gallery.index', 'color' => 'info'],
            ['label' => 'Offers', 'value' => $stats['offers'] ?? 0, 'icon' => 'ri-gift-line', 'route' => 'offer.index', 'color' => 'danger'],
            ['label' => 'Unread Messages', 'value' => $stats['unreadMessages'] ?? 0, 'icon' => 'ri-mail-unread-line', 'route' => 'contactMessage.index', 'color' => 'primary'],
            ['label' => 'Subscribers', 'value' => $stats['subscribers'] ?? 0, 'icon' => 'ri-mail-send-line', 'route' => 'subscriber.index', 'color' => 'secondary'],
        ];
    @endphp
    @foreach($cards as $card)
    <div class="col-xl-4 col-md-6">
        <a href="{{ route($card['route']) }}" @spa class="text-decoration-none">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">{{ $card['label'] }}</p>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-0">{{ $card['value'] }}</h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-{{ $card['color'] }}-subtle text-{{ $card['color'] }} rounded-circle fs-3">
                                <i class="{{ $card['icon'] }}"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="row">
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Quick Actions</h5></div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('banner.index') }}" @spa class="btn btn-danger"><i class="ri-add-line align-bottom me-1"></i> Add Banner</a>
                <a href="{{ route('menuItem.index') }}" @spa class="btn btn-warning"><i class="ri-add-line align-bottom me-1"></i> Add Menu Item</a>
                <a href="{{ route('location.index') }}" @spa class="btn btn-success"><i class="ri-add-line align-bottom me-1"></i> Add Location</a>
                <a href="{{ route('siteContent.index') }}" @spa class="btn btn-outline-primary">Homepage Content</a>
                <a href="{{ route('companyDetails') }}" @spa class="btn btn-outline-secondary">Company Details &amp; Socials</a>
                <a href="{{ route('page-seo.index') }}" @spa class="btn btn-outline-secondary">Page SEO</a>
                <a href="{{ route('frontend.home') }}" target="_blank" class="btn btn-light border">View Website</a>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Contact Messages</h5>
                <a href="{{ route('contactMessage.index') }}" @spa class="btn btn-sm btn-soft-primary">View all</a>
            </div>
            <div class="card-body">
                @forelse($recentMessages ?? [] as $message)
                <div class="d-flex align-items-start border-bottom py-2">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $message->name }} <small class="text-muted">&lt;{{ $message->email }}&gt;</small></h6>
                        <p class="mb-0 text-muted">{{ $message->subject ?? 'General enquiry' }}@if($message->location) &middot; {{ $message->location }}@endif</p>
                        <small class="text-muted">{{ $message->created_at?->diffForHumans() }}</small>
                    </div>
                    <span class="badge {{ $message->status ? 'bg-success' : 'bg-warning' }}">{{ $message->status ? 'Read' : 'Unread' }}</span>
                    <a href="{{ route('contactMessage.index') }}" @spa class="btn btn-sm btn-soft-primary ms-2">View</a>
                </div>
                @empty
                <p class="text-muted mb-0">No contact messages yet. Messages from the website contact form will appear here.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Newsletter Subscribers</h5>
                <a href="{{ route('subscriber.index') }}" @spa class="btn btn-sm btn-soft-primary">View all</a>
            </div>
            <div class="card-body">
                @forelse($latestSubscribers ?? [] as $subscriber)
                <div class="d-flex align-items-start border-bottom py-2">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $subscriber->email }}</h6>
                        <small class="text-muted">{{ $subscriber->created_at?->diffForHumans() }}</small>
                    </div>
                    <span class="badge {{ $subscriber->status ? 'bg-success' : 'bg-secondary' }}">{{ $subscriber->status ? 'Active' : 'Inactive' }}</span>
                </div>
                @empty
                <p class="text-muted mb-0">No subscribers yet. People who join via the newsletter forms will appear here.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
