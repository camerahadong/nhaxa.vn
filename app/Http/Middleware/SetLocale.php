<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    protected $locales = ['vi', 'en'];

    public function handle(Request $request, Closure $next)
    {
        // Check URL segment first
        $segment = $request->segment(1);
        if (in_array($segment, $this->locales)) {
            App::setLocale($segment);
            session(['locale' => $segment]);
        } else {
            // Fallback to session
            $locale = session('locale', config('app.locale', 'vi'));
            App::setLocale($locale);
        }

        return $next($request);
    }
}
