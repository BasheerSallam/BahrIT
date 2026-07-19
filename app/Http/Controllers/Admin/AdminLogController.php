<?php

namespace App\Http\Controllers\Admin;

use App\Models\AdminLog;

class AdminLogController extends BaseController
{
    public function index()
    {
        $logs = AdminLog::with('user')->orderBy('created_at', 'desc')->paginate(50);
        return view('admin.cruds.admin-logs.index', compact('logs'));
    }

    public function show(AdminLog $log)
    {
        return view('admin.cruds.admin-logs.show', compact('log'));
    }
}
