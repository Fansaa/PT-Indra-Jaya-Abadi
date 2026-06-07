<?php
namespace App\Http\Controllers;
use App\Models\GalleryPhoto;

class GalleryController extends Controller {
    public function index() {
        return view('gallery.index', ['photos' => GalleryPhoto::orderBy('created_at', 'desc')->paginate(24)]);
    }
}
