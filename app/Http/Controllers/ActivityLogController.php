<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ActivityLogController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $this->authorize('viewAny', ActivityLog::class); // Only admin
        $logs = ActivityLog::with('user')->latest()->paginate(20);
        return view('logs.index', compact('logs'));
    }
}
