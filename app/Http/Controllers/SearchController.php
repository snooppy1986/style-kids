<?php

namespace App\Http\Controllers;

class SearchController extends Controller
{
    public function index($search, ?int $category = null)
    {
        return view('search.index', compact('search', 'category'));
    }
}
