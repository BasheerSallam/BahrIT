<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisits
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldTrack($request)) {
            Visit::create([
                'page' => $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'visited_at' => now(),
            ]);
        }

        return $next($request);
    }

    private function shouldTrack(Request $request): bool
    {
        if ($request->isMethod('GET') === false) return false;
        if (str_starts_with($request->path(), 'admin')) return false;
        if (str_starts_with($request->path(), '_debugbar')) return false;
        if (str_starts_with($request->path(), 'telescope')) return false;
        if ($request->path() === 'livewire/message/*') return false;

        return true;
    }
}
