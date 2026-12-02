<?php

declare(strict_types=1);

namespace App\Providers;

use App\Support\Herd;
use Illuminate\Foundation\DevCommands;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->leaveServingToHerd();
        $this->registerTodayDirective();
    }

    /**
     * `@today` prints today's date in the app timezone as a <time> element, in the
     * format from config('app.date_format'), so a page never needs a date by hand.
     */
    private function registerTodayDirective(): void
    {
        Blade::directive('today', static fn (): string => '<time datetime="<?php echo now()->toDateString(); ?>">'
            ."<?php echo e(now()->format(config('app.date_format'))); ?></time>");
    }

    /**
     * `php artisan dev` starts `artisan serve` by default. When Herd already
     * serves this directory that second server is redundant — and it claims
     * APP_PORT, so two Herd projects running `composer run dev` side by side collide on
     * it. Vite, the queue listener and the log tail still run.
     *
     * Windows has no HOME; USERPROFILE is the same directory there.
     */
    private function leaveServingToHerd(): void
    {
        if (! $this->app->runningConsoleCommand('dev')) {
            return;
        }

        if (Herd::forHome((string) (getenv('HOME') ?: getenv('USERPROFILE')))->servesPath(base_path())) {
            DevCommands::except('server');
        }
    }
}
