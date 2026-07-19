<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\LogsAdminActions;

abstract class BaseController extends Controller
{
    use LogsAdminActions;

    protected string $viewPrefix = 'admin.cruds.';

    protected function view(string $view, array $data = []): \Illuminate\View\View
    {
        return view($this->viewPrefix . $view, $data);
    }
}
