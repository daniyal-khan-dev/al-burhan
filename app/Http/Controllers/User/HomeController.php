<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Service;
use App\Models\Admin\Testimonial;
use App\Models\Admin\FAQS;
use App\Models\Admin\Doctor;

class HomeController extends Controller
{

    public function Home()
    {
        $services = Service::where('status', 1)->get();
        $testimonials = Testimonial::where('status', 1)->get();
        $faqs = FAQS::where('status', 1)->get();
        $doctors = Doctor::where('status', '1')->orderByDesc('rating')->get();
        return view('user.index', compact('services', 'testimonials', 'faqs', 'doctors'));
    }
}
