<?php

namespace App\Http\Controllers;

use App\Models\Certification;

class AboutController extends Controller
{
    public function index()
    {
        return view('about', [
            'certifications' => Certification::all(),
        ]);
    }
}
