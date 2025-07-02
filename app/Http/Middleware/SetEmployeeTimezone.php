<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetEmployeeTimezone
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (Auth::check()) {
            $employee = auth()->user()->employee; // or just Auth::user() if same model
            if ($employee && $employee->region && $employee->region->timezone) {
                $timezone = $employee->region->timezone;
                config(['app.timezone' => $timezone]);
                date_default_timezone_set($timezone);
               // \Log::info("🕒 Timezone set to {$timezone} for employee {$employee->full_name} now the time is:" . now() );
            }
        }

        return $next($request);
    }
}
