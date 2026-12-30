<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetApplicationLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->session()->get('locale', config('app.locale', 'id'));
        if (! array_key_exists($locale, __('ui.languages', [], 'id'))) {
            $locale = 'id';
        }
        App::setLocale($locale);

        return $next($request);
    }
}
