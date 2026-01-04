<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data kategori
        $categories = Category::all();
        
        // Ambil data jasa (bisa ditambah pagination nanti)
        $services = Service::with(['user', 'category'])->latest()->get();

        return view('home', compact('categories', 'services'));
    }
}