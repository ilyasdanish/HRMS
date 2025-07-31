<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Telescope\IncomingEntry;
use Laravel\Telescope\Telescope;
use Laravel\Telescope\TelescopeApplicationServiceProvider;

class TelescopeServiceProvider extends TelescopeApplicationServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Telescope::night();

        $this->hideSensitiveRequestDetails();

        $isLocal = $this->app->environment('local');

        Telescope::filter(function (IncomingEntry $entry) use ($isLocal) {
            if (env('TELESCOPE_KEY', false) | $this->app->isLocal()) {
                return true;
            }

            return $entry->isReportableException() ||
                    $entry->isFailedRequest() ||
                    $entry->isRequest() ||
                    $entry->isFailedJob() ||
                    $entry->isScheduledTask() ||
                    $entry->hasMonitoredTag();
        });

        // Add Telescope tag status
//        Telescope::tag(function (IncomingEntry $entry) {
//            if ($entry->type === 'request') {
//                return [
//                    'status:'.$entry->content['response_status'],
//                    'method:'.$entry->content['method'],
//                    'path:'.$entry->content['uri'],
//                ];
//            }
//            return [];
//        });
    }

    /**
     * Prevent sensitive request details from being logged by Telescope.
     */
    protected function hideSensitiveRequestDetails(): void
    {
        if ($this->app->environment('local')) {
            return;
        }

        Telescope::hideRequestParameters(['_token']);

        Telescope::hideRequestHeaders([
            'cookie',
            'x-csrf-token',
            'x-xsrf-token',
        ]);
    }

    /**
     * Register the Telescope gate.
     *
     * This gate determines who can access Telescope in non-local environments.
     */
    protected function gate(): void
    {
        Gate::define('viewTelescope', function ($user) {
            return in_array($user->email, [
                'iyaqoob@enttec.com', 'nicolas@enttec.com'
            ]);
        });
    }
}
