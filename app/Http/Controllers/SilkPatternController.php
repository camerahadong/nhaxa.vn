<?php

namespace App\Http\Controllers;

use App\Models\SilkPattern;

class SilkPatternController extends Controller
{
    public function index()
    {
        $patterns = SilkPattern::active()->orderBy('sort_order')->paginate(12);
        return view('pages.silk-patterns', compact('patterns'));
    }
}
