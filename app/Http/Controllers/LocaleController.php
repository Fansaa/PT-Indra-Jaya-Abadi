<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class LocaleController extends Controller {
    public function switch(string $locale, Request $request) {
        if (in_array($locale, ['id', 'en'])) {
            session(['locale' => $locale]);
        }
        $previous = url()->previous();
        $safe = str_starts_with($previous, config('app.url')) ? $previous : url('/');
        return redirect()->to($safe);
    }
}
