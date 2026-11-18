<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LocaleMiddleware
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next): Response
  {
    // Locale is enabled and allowed to be changed
    $locale = session()->get('locale', 'th');
    if (in_array($locale, ['en', 'fr', 'ar', 'de', 'th'])) {
      app()->setLocale($locale);
    }

    return $next($request);
  }
}
