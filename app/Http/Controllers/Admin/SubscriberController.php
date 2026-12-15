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
                ->addColumn('action', fn ($row) => $this->actionDropdown($row, route('subscriber.delete', $row->id), '#subscriberTable'))
                ->editColumn('created_at', fn ($row) => $row->created_at?->format('d M Y, h:i A'))
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return spa('admin.subscriber.index');
    }

    public function edit($id)
    {
        return response()->json(Subscriber::findOrFail($id));
    }

    public function update(Request $request)
    {
        $subscriber = Subscriber::findOrFail($request->codeid);

        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:subscribers,email,' . $subscriber->id,
            'status' => 'nullable|in:0,1',
        ]);

        if ($subscriber->update($validated)) {
            return response()->json(['message' => 'Subscriber updated successfully!'], 200);
        }

        return response()->json(['message' => 'Failed to update subscriber.'], 500);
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
