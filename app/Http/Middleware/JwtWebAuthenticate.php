<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class JwtWebAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            \Log::info('JwtWebAuth: Already authenticated via session', [
                'user_id' => auth()->id()
            ]);
            return $next($request);
        }

        $token = $request->cookie('jwt_token');

        \Log::info('JwtWebAuth: Checking JWT token', [
            'url' => $request->url(),
            'has_token' => $token ? 'yes' : 'no',
            'token_preview' => $token ? substr($token, 0, 30) . '...' : null
        ]);

        if (!$token) {
            \Log::warning('JwtWebAuth: No token found, redirecting to login');
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để tiếp tục');
        }

        try {
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                \Log::error('JwtWebAuth: User not found after token verification');
                return redirect()->route('login')->with('error', 'Người dùng không tồn tại');
            }

            \Log::info('JwtWebAuth: User authenticated successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role
            ]);

            auth()->login($user);

            return $next($request);

        } catch (TokenExpiredException $e) {
            \Log::warning('JwtWebAuth: Token expired, attempting refresh');
            
            try {
                $newToken = JWTAuth::setToken($token)->refresh();
                $user = JWTAuth::setToken($newToken)->authenticate();
                
                if ($user) {
                    auth()->login($user);
                    
                    $cookie = cookie('jwt_token', $newToken, 60 * 24 * 7, '/', null, false, true, false, 'lax');
                    
                    \Log::info('JwtWebAuth: Token refreshed successfully');
                    
                    return $next($request)->cookie($cookie);
                }

            } catch (JWTException $refreshError) {
                \Log::error('JwtWebAuth: Failed to refresh token', [
                    'error' => $refreshError->getMessage()
                ]);
            }
            
            $cookie = cookie()->forget('jwt_token');
            return redirect()->route('login')
                ->cookie($cookie)
                ->with('error', 'Phiên đăng nhập đã hết hạn, vui lòng đăng nhập lại');

        } catch (TokenInvalidException $e) {
            \Log::error('JwtWebAuth: Invalid token', [
                'error' => $e->getMessage()
            ]);
            
            $cookie = cookie()->forget('jwt_token');
            return redirect()->route('login')
                ->cookie($cookie)
                ->with('error', 'Token không hợp lệ, vui lòng đăng nhập lại');

        } catch (JWTException $e) {
            \Log::error('JwtWebAuth: JWT Exception', [
                'error' => $e->getMessage(),
                'class' => get_class($e)
            ]);
            
            $cookie = cookie()->forget('jwt_token');
            return redirect()->route('login')
                ->cookie($cookie)
                ->with('error', 'Có lỗi xảy ra với xác thực, vui lòng đăng nhập lại');

        } catch (\Exception $e) {
            \Log::error('JwtWebAuth: General Exception', [
                'error' => $e->getMessage(),
                'class' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);
            
            $cookie = cookie()->forget('jwt_token');
            return redirect()->route('login')
                ->cookie($cookie)
                ->with('error', 'Có lỗi xảy ra, vui lòng đăng nhập lại');
        }
    }
}