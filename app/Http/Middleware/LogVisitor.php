<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;

class LogVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

            $ref = $request->headers->get('referer');
            $source = 'Website';

            if ($ref) {
            if (str_contains($ref, 'instagram.com')) $source = 'Instagram';
            elseif (str_contains($ref, 'facebook.com')) $source = 'Facebook';
            elseif (str_contains($ref, 'google.com')) $source = 'Google';
            elseif (str_contains($ref, 'tiktok.com')) $source = 'TikTok';
            else $source = 'Referral';
            }

            DB::table('visitors')->insert([
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('visitors')->updateOrInsert(
        ['ip_address' => request()->ip()],
        ['updated_at' => now()]
        );
            return $next($request);
    }
}
