<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __construct()
    {
        if (!session()->has('id_user')) {
            abort(403);
        }

        if (session('role') !== 'pemilik') {
            abort(403);
        }
    }

    public function index(Request $request)
    {
        $search = $request->search;

        $logs = ActivityLog::when($search, function ($query) use ($search) {

            $query->where('username', 'like', "%{$search}%")
                ->orWhere('aktivitas', 'like', "%{$search}%");

        })

        ->orderBy('created_at', 'desc')

        ->paginate(10)

        ->withQueryString();

        return view(
            'pemilik.activity-log.index',
            compact(
                'logs',
                'search'
            )
        );
    }
}