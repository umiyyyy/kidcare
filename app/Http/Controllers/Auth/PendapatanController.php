<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PendapatanController extends Controller
{
    public function index()
    {
        return view('admin.pendapatanbulanan');
    }
}
