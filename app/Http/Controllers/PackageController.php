<?php

namespace App\Http\Controllers;

use App\Catalog\EggPackageCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $selected = $request->query('package');

        return view('packages.index', [
            'packages' => EggPackageCatalog::all(),
            'selected' => is_string($selected) && EggPackageCatalog::find($selected) ? $selected : null,
        ]);
    }
}
