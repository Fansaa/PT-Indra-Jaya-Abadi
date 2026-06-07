<?php
namespace App\Http\Controllers;
use App\Models\{Project, Certification};

class HomeController extends Controller {
    public function index() {
        return view('home', [
            'featured' => Project::latest()->take(6)->get(),
            'certifications' => Certification::all(),
        ]);
    }
}
