<?php

namespace App\Http\Middleware;

use App\Models\MemberUser;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * 会员接口 Sanctum 授权中间件
 */
class MemberApiAuth
{
    /**
     * 处理传入请求
     */
    public function handle(Request $request, Closure $next)
    {
        $tokenString = $request->bearerToken();
        if (! $tokenString) {
            return $this->errorResponse('缺少token');
        }

        $accessToken = PersonalAccessToken::findToken($tokenString);

        if (! $accessToken) {
            return $this->errorResponse('token无效');
        }

        if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
            return $this->errorResponse('token过期');
        }

        $tokenable = $accessToken->tokenable;

        if (! $tokenable instanceof MemberUser) {
            return $this->errorResponse('token无效');
        }

        // 绑定当前用户到 Sanctum guard
        Auth::shouldUse('memberapi');
        Auth::guard('memberapi')->setUser($tokenable);
        Auth::setUser($tokenable);
        $request->setUserResolver(fn () => $tokenable);

        // 将 token 实例传递给后续逻辑（可选）
        $request->attributes->set('memberapi_access_token', $accessToken);

        return $next($request);
    }

    protected function errorResponse(string $message)
    {
        return response()->json([
            'code' => 402,
            'msg'  => $message,
            'data' => [],
        ], 402);
    }
}
