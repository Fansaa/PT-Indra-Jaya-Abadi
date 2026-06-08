<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class LocaleController extends Controller {
    public function switch(string $locale, Request $request) {
        if (in_array($locale, ['id', 'en'])) {
            session(['locale' => $locale]);
        }
        $previous  = url()->previous();
        $prevHost  = parse_url($previous, PHP_URL_HOST);
        $appHost   = parse_url(config('app.url'), PHP_URL_HOST);
        $safe      = ($prevHost !== null && $prevHost === $appHost) ? $previous : url('/');
        return redirect()->to($safe);
    }
}
