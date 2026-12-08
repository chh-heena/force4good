<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\CountryContext;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->to($request->user()->dashboardUrl());
        }

        return view('pages.login', [
            'loginRole' => $request->query('role'),
        ]);
    }

    public function login(Request $request): RedirectResponse|JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        /** @var User $user */
        $user = $request->user();
        $userRegion = CountryContext::normalize($user->region);
        $sessionRegion = CountryContext::normalize($request->session()->get('region', CountryContext::INDIA));
        $regionMismatch = $sessionRegion !== $userRegion;
        $regionNotice = null;

        $request->session()->regenerate();
        CountryContext::setSessionRegion($request, $userRegion);
        $volunteer = $user->volunteer;

        if ($user->isVolunteer() && ($volunteer === null || ! $volunteer->isActive())) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Your volunteer account is not active. Please contact support.',
            ]);
        }

        if ($regionMismatch) {
            $regionNotice = 'Your account is registered in '.ucfirst($userRegion).". We're redirecting you to the ".ucfirst($userRegion).' site.';
            $request->session()->flash(
                'region_notice',
                $regionNotice
            );
        }

        $url = $user->dashboardUrl();

        if ($request->expectsJson()) {
            return response()->json([
                'redirect' => $url,
                'notice' => $regionNotice,
            ]);
        }

        return redirect()->to($url);
    }

    public function showForgotPasswordForm(): View
    {
        return view('pages.password.email');
    }

    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT || $status === Password::INVALID_USER) {
            return back()->with('status', 'If an account exists for that email, a reset link has been sent.');
        }

        throw ValidationException::withMessages([
            'email' => [__($status)],
        ]);
    }

    public function showResetPasswordForm(Request $request, string $token): View
    {
        return view('pages.password.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return redirect()->route('login')->with('status', __($status));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showAdminLoginForm(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([...$credentials, 'role' => User::ROLE_ADMIN], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function adminLogout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
