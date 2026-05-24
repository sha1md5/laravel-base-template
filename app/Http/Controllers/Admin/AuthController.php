<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Services\AuthService;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

final class AuthController extends Controller
{
    public function showLogin(): Renderable
    {
        return view('admin.login');
    }

    public function login(LoginRequest $request, AuthService $auth): RedirectResponse
    {
        ['email' => $email, 'password' => $password] = $request->validated();

        $user = $auth->attemptAdminLogin($email, $password);

        if ($user === null) {
            throw ValidationException::withMessages([
                'email' => __('admin.invalid_credentials'),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function dashboard(): Renderable
    {
        return view('admin.dashboard', [
            'horizonUrl'   => '/' . ltrim((string) config('horizon.path'), '/'),
            'telescopeUrl' => '/' . ltrim((string) config('telescope.path'), '/'),
            'apiDocsUrl'   => (string) config('scribe.laravel.docs_url', '/admin/api-specs'),
        ]);
    }
}
