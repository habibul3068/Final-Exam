<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index()
    {
        $services = Service::where('status', 1)->latest()->take(3)->get();
        return view('website.home.index', compact('services'));
    }

    public function about()
    {
        return view('website.about.index');
    }

    public function service()
    {
        $services = Service::where('status', 1)->get();
        return view('website.service.index', compact('services'));
    }

    public function contact()
    {
        return view('website.contact.index');
    }
}
