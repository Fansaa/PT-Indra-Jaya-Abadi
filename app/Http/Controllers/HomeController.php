<?php
namespace App\Http\Controllers;
use App\Models\{Project, Certification};

class HomeController extends Controller {
    public function index() {
        return view('home', [
            'featured' => Project::orderByRaw('CASE WHEN start_date IS NULL THEN 1 ELSE 0 END, start_date DESC')->take(6)->get(),
            'certifications' => Certification::all(),
        ]);
    }
}
