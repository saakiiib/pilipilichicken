<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SubscriberController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $subscribers = Subscriber::select(['id', 'email', 'status', 'created_at'])->latest();

            return DataTables::of($subscribers)
                ->addIndexColumn()
                ->addColumn('status', fn ($row) => $this->statusSwitch($row, route('subscriber.toggleStatus'), '#subscriberTable'))
                ->addColumn('action', function ($row) {
                    return '<div class="dropdown"><button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ri-more-fill align-middle"></i></button>'
                        . '<ul class="dropdown-menu dropdown-menu-end">'
                        . '<li><button class="dropdown-item deleteBtn" data-delete-url="' . route('subscriber.delete', $row->id) . '" data-method="DELETE" data-table="#subscriberTable"><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete</button></li>'
                        . '</ul></div>';
                })
                ->editColumn('created_at', fn ($row) => $row->created_at?->format('d M Y, h:i A'))
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return spa('admin.subscriber.index');
    }

    public function delete($id)
    {
        $subscriber = Subscriber::find($id);
        if (! $subscriber) {
            return response()->json(['message' => 'Subscriber not found.'], 404);
        }
        $subscriber->delete();

        return response()->json(['message' => 'Subscriber deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $subscriber = Subscriber::find($request->id);
        if (! $subscriber) {
            return response()->json(['message' => 'Subscriber not found'], 404);
        }
        $subscriber->status = $request->status;
        $subscriber->save();

        return response()->json(['message' => 'Subscriber status updated successfully'], 200);
    }
}
