@extends('admin.pages.master')
@section('title', 'Dashboard')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Locations</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $stats['locations'] ?? 0 }}">0</span></h4>
                            <a href="{{ route('location.index') }}" @spa class="text-decoration-underline">View locations</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-danger rounded fs-3">
                                <i class="bx bx-map text-danger"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Menu Items</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $stats['menuItems'] ?? 0 }}">0</span></h4>
                            <a href="{{ route('menuItem.index') }}" @spa class="text-decoration-underline">View menu items</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-success rounded fs-3">
                                <i class="bx bx-restaurant text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Offers</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $stats['offers'] ?? 0 }}">0</span></h4>
                            <a href="{{ route('offer.index') }}" @spa class="text-decoration-underline">View offers</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-warning rounded fs-3">
                                <i class="bx bx-gift text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Newsletter Subscribers</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $stats['subscribers'] ?? 0 }}">0</span></h4>
                            <a href="{{ route('subscriber.index') }}" @spa class="text-decoration-underline">View subscribers</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-primary rounded fs-3">
                                <i class="bx bx-envelope text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Latest Contact Messages</h4>
                    <div class="flex-shrink-0">
                        <a href="{{ route('contactMessage.index') }}" @spa class="text-decoration-underline">View all</a>
                    </div>
                </div>
                <div class="card-body">
                    @forelse ($latestMessages ?? [] as $message)
                        <div class="d-flex align-items-center py-2 border-bottom">
                            <div class="flex-grow-1">
                                <h5 class="fs-14 my-1">{{ $message->name }}</h5>
                                <span class="text-muted">{{ \Illuminate\Support\Str::limit($message->subject ?: 'General enquiry', 50) }}@if($message->location) &middot; {{ $message->location }}@endif</span>
                            </div>
                            <span class="text-muted flex-shrink-0 ms-2">{{ $message->created_at?->format('d M Y') }}</span>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No contact messages yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Recent Subscribers</h4>
                    <div class="flex-shrink-0">
                        <a href="{{ route('subscriber.index') }}" @spa class="text-decoration-underline">View all</a>
                    </div>
                </div>
                <div class="card-body">
                    @forelse ($latestSubscribers ?? [] as $subscriber)
                        <div class="d-flex align-items-center py-2 border-bottom">
                            <div class="flex-grow-1">
                                <h5 class="fs-14 my-1">{{ $subscriber->email }}</h5>
                                <span class="text-muted">{{ $subscriber->created_at?->format('d M Y') }}</span>
                            </div>
                            @if ($subscriber->status)
                                <span class="badge badge-soft-success flex-shrink-0 ms-2">Active</span>
                            @else
                                <span class="badge badge-soft-danger flex-shrink-0 ms-2">Inactive</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">No subscribers yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Testimonials</p>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $stats['testimonials'] ?? 0 }}">0</span></h4>
                            <a href="{{ route('testimonial.index') }}" @spa class="text-decoration-underline">View testimonials</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-info rounded fs-3">
                                <i class="bx bx-star text-info"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Contact Messages</p>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value"
                                    data-target="{{ $stats['messages'] ?? 0 }}">0</span></h4>
                            <a href="{{ route('contactMessage.index') }}" @spa class="text-decoration-underline">View messages</a>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-secondary rounded fs-3">
                                <i class="bx bx-message-rounded text-secondary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
