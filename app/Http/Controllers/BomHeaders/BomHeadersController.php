<?php

namespace App\Http\Controllers\BomHeaders;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BomHeadersController extends Controller
{
    public function index()
    {
        return view('admin/productionplans.create');
    }
}
