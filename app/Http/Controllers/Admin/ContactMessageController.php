<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ContactMessageController extends Controller
{
    use Concerns\HandlesImageUpload;

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $messages = ContactMessage::select(['id', 'name', 'email', 'subject', 'location', 'message', 'status', 'created_at'])->orderBy('id', 'desc');

            return DataTables::of($messages)
                ->addIndexColumn()
                ->addColumn('message_preview', fn ($row) => Str::limit($row->message, 60))
                ->addColumn('status', function ($row) {
                    $checked = $row->status ? 'checked' : '';

                    return '<div class="form-check form-switch"><input class="form-check-input toggle-switch" type="checkbox" data-id="' . $row->id . '" data-url="' . route('contactMessage.toggleStatus') . '" data-table="#contactMessageTable" ' . $checked . '><span class="ms-2">Read</span></div>';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="dropdown"><button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ri-more-fill align-middle"></i></button>'
                        . '<ul class="dropdown-menu dropdown-menu-end">'
                        . '<li><button class="dropdown-item viewBtn" rid="' . $row->id . '"><i class="ri-eye-fill align-bottom me-2 text-muted"></i> View</button></li>'
                        . '<li><button class="dropdown-item deleteBtn" data-delete-url="' . route('contactMessage.delete', $row->id) . '" data-method="DELETE" data-table="#contactMessageTable"><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete</button></li>'
                        . '</ul></div>';
                })
                ->editColumn('created_at', fn ($row) => $row->created_at?->format('d M Y, h:i A'))
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return spa('admin.contact-message.index');
    }

    public function edit($id)
    {
        $message = ContactMessage::findOrFail($id);
        if (! $message->status) {
            $message->update(['status' => 1]);
        }

        return response()->json($message);
    }

    public function delete($id)
    {
        $message = ContactMessage::find($id);
        if (! $message) {
            return response()->json(['message' => 'Message not found.'], 404);
        }
        $message->delete();

        return response()->json(['message' => 'Message deleted successfully.'], 200);
    }

    public function toggleStatus(Request $request)
    {
        $message = ContactMessage::find($request->id);
        if (! $message) {
            return response()->json(['message' => 'Message not found'], 404);
        }
        $message->status = (bool) $request->status;
        $message->save();

        return response()->json(['message' => 'Message status updated successfully'], 200);
    }
}
