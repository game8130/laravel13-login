<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    /**
     * 顯示登入頁面（Vue 元件：resources/js/pages/Auth/Login.vue）
     */
    public function showLoginForm(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function login(Request $request): RedirectResponse
    {
        // 1. 驗證欄位
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        // 2. 嘗試登入
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // 登入成功：重新導向到後台或首頁
            return redirect()->intended('/dashboard');
        }

        // 3. 登入失敗：拋出驗證錯誤，Inertia 會自動把錯誤帶回前端表單
        throw ValidationException::withMessages([
            'email' => '登入失敗，帳號或密碼錯誤。',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
