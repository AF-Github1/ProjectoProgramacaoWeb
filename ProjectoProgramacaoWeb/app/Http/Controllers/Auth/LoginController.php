<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Admin;
use App\Services\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(private readonly AdminActionLogger $logger) {}

    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $throttleKey = Str::transliterate(
            Str::lower($request->string('email')->toString()).'|'.$request->ip()
        );

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['email' => __('auth.throttle', ['seconds' => $seconds])])
                ->onlyInput('email');
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::guard('client')->attempt($credentials, $remember)) {
            RateLimiter::clear($throttleKey);
            Auth::guard('admin')->logout();
            $request->session()->regenerate();
            $this->discardCrossRoleIntended($request, ['/admin']);

            return redirect()->intended(route('client.dashboard'));
        }

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            RateLimiter::clear($throttleKey);
            Auth::guard('client')->logout();
            $request->session()->regenerate();
            $request->session()->forget('url.intended');

            $admin = Auth::guard('admin')->user();
            if ($admin instanceof Admin) {
                $this->logger->log($admin, 'Iniciou sessão no painel de administração.');
            }

            return redirect()->route('admin.dashboard');
        }

        RateLimiter::hit($throttleKey);

        return back()
            ->withErrors(['email' => __('auth.failed')])
            ->onlyInput('email');
    }

    /**
     * @param  list<string>  $forbiddenPrefixes
     */
    private function discardCrossRoleIntended(LoginRequest $request, array $forbiddenPrefixes): void
    {
        $intended = $request->session()->get('url.intended');

        if (! is_string($intended)) {
            return;
        }

        $path = parse_url($intended, PHP_URL_PATH) ?: '';

        foreach ($forbiddenPrefixes as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                $request->session()->forget('url.intended');

                return;
            }
        }
    }
}
