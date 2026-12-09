<?php

namespace App\Http\Middleware;

use App\Models\CbtPengaturan;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckExambroMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $setting = CbtPengaturan::first();
        if (!$setting || $setting->blokir_browser !== 'ya') {
            return $next($request);
        }

        $ua = (string) $request->userAgent();
        $keyword = trim((string) ($setting->exambro_user_agent ?: 'Exambro'));

        if ($keyword !== '' && stripos($ua, $keyword) === false) {
            return response()->view('cbt.browser-blocked', [
                'setting' => $setting,
            ], 403);
        }

        return $next($request);
    }
}
