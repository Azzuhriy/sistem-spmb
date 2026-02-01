<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GlobalSettingsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $settings = \App\Models\Pengaturan::all()->pluck('value', 'key')->toArray();

        // Decode brosur JSON if it exists
        if (isset($settings['brosur'])) {
            $settings['brosur'] = json_decode($settings['brosur'], true) ?? [];
        } else {
            $settings['brosur'] = [];
        }
        
        // Fetch real database counts
        $stats = [
            'total_siswa' => \App\Models\Siswa::count(),
            'total_jurusan' => \App\Models\Jurusan::count(),
            'total_diterima' => \App\Models\Pendaftaran::where('status_pendaftaran', 'diterima')->count(),
        ];

        view()->share('global_settings', $settings);
        view()->share('global_stats', $stats);
        
        return $next($request);
    }
}
