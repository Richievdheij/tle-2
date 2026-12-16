<?php

declare(strict_types=1);

namespace App\Providers;

use App\Support\Herd;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\DevCommands;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
        $this->limitPasswordResets();
    }

    /**
     * Limits for routes/auth.php, on top of the one mail a minute per account in config/auth.php.
     *
     * Per visitor, so nobody can use up the daily limit of the mail account, and
     * per address, so nobody can flood a stranger's inbox from several places.
     */
    private function limitPasswordResets(): void
    {
        $refuse = static function (Request $request, array $headers): RedirectResponse {
            $seconds = is_numeric($headers['Retry-After'] ?? null) ? (int) $headers['Retry-After'] : 60;
            $minutes = max(1, (int) ceil($seconds / 60));

            return back()->withInput($request->only('email'))
                ->with('error', "Too many attempts. Please try again in {$minutes} ".Str::plural('minute', $minutes).'.');
        };

        RateLimiter::for('password-reset-link', static function (Request $request) use ($refuse): array {
            $email = $request->input('email');

            return [
                Limit::perMinute(5)->by('ip|'.$request->ip())->response($refuse),
                Limit::perHour(5)->by('email|'.(is_string($email) ? Str::transliterate(Str::lower($email)) : ''))->response($refuse),
            ];
        });

        RateLimiter::for('password-reset', static fn (Request $request): Limit => Limit::perMinute(10)->by($request->ip())->response($refuse));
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
