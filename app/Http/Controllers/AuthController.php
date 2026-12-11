<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'password.required' => 'Mật khẩu không được để trống',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Verify credentials manually first
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email hoặc mật khẩu không đúng')->withInput();
        }

        try {
            // Try JWT authentication
            $token = \JWTAuth::fromUser($user);
            
            \Log::info('Login successful', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role
            ]);

            // Create JWT cookie
            $cookie = cookie(
                'jwt_token',
                $token,
                60 * 24 * 7,  // 7 days
                '/',
                null,
                false,
                true,
                false,
                'lax'
            );

            // Set user in session
            Auth::login($user);

            // Redirect based on role
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->cookie($cookie)
                    ->with('success', 'Đăng nhập thành công!');
            }

            return redirect()->route('home')
                ->cookie($cookie)
                ->with('success', 'Đăng nhập thành công!');

        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            \Log::error('JWT Exception during login', [
                'error' => $e->getMessage()
            ]);

            // Fallback: login without JWT
            Auth::login($user);

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Đăng nhập thành công!');
            }

            return redirect()->route('home')
                ->with('success', 'Đăng nhập thành công!');
            
        } catch (\Exception $e) {
            \Log::error('General exception during login', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại')->withInput();
        }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'required|accepted',
        ], [
            'name.required' => 'Họ tên không được để trống',
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'email.unique' => 'Email đã được sử dụng',
            'phone.required' => 'Số điện thoại không được để trống',
            'password.required' => 'Mật khẩu không được để trống',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
            'terms.accepted' => 'Bạn phải đồng ý với điều khoản sử dụng',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'customer',
            ]);

            //create JWT token
            try {
                $token = \JWTAuth::fromUser($user);
                $cookie = cookie(
                    'jwt_token',
                    $token,
                    60 * 24 * 7,
                    '/',
                    null,
                    false,
                    true,
                    false,
                    'lax'
                );
            } catch (\Exception $e) {
                \Log::warning('Failed to create JWT token for new user', [
                    'error' => $e->getMessage()
                ]);
                $cookie = null;
            }

            // Login user
            Auth::login($user);

            if ($cookie) {
                return redirect()->route('home')
                    ->cookie($cookie)
                    ->with('success', 'Đăng ký thành công!');
            }

            return redirect()->route('home')
                ->with('success', 'Đăng ký thành công!');

        } catch (\Exception $e) {
            \Log::error('Registration failed', [
                'error' => $e->getMessage()
            ]);
            
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại')->withInput();
        }
    }

    public function logout(Request $request)
    {
        try {
            $token = $request->cookie('jwt_token');
            
            if ($token) {
                try {
                    \JWTAuth::setToken($token)->invalidate();
                } catch (\Exception $e) {
                }
            }
        } catch (\Exception $e) {
        }

        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $cookie = cookie()->forget('jwt_token');

        return redirect()->route('login')
            ->cookie($cookie)
            ->with('success', 'Đăng xuất thành công!');
    }
}