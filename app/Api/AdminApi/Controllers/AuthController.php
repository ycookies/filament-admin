<?php
namespace App\Api\AdminApi\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\BodyParameter;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Support\Str;
use App\Services\NoticeService;
use App\Services\SellerService;
#[Group('授权','授权',1)]
class AuthController
{
    /**
     * 用户登陆
     * @unauthenticated
     */
    public function login(Request $request){
        $request->validate(
            [
                /**
                 * 用户名
                 * @default 杨光
                 */
                'username' => 'required',
                /**
                 * 登陆密码
                 * @default 12345678
                 */
                'password' => 'required',
            ], [
                'username.required' => '请填写用户名',
                'password.required' => '请填写密码',
            ]
        );

        $username = $request->get('username');
        $password = $request->get('password');

        $MemberUserModel = '\App\Models\MemberUser';

        $center = $MemberUserModel::where(['username'=>$username])->first(); // 'is_active'=>1

        if(empty($center)){
            return response()->json([
                'code'  => 500,
                'msg'   => '账户信息不存在'
            ]);
        }
        if($center->is_active != 1){
            return response()->json([
                'code'   => 500,
                'msg'    => '该账户未激活',
                'status' => 0,
                'data'   => (object)[],
            ]);
        }

        if(!Hash::check($password, $center->password)){
            return [
                'code'  => 500,
                'msg'   => '账户密码不正确'
            ];
        }

        if (!$token = auth('memberapi')->fromUser($center)) {
            return response()->json([
                'code'  => 500,
                'msg'   => '登录失败',
            ]);
        }
        // 生成唯一的 jti
        $jti = Str::uuid()->toString();

        // 更新用户的 jti
        $center->login_status = 1;// 登陆中
        $center->jti          = $jti;
        $center->save();

        // 生成 token 并包含 jti
        $customClaims = ['jti' => $jti];

        // 设置token有效期为5年（5*365*24*60=262800分钟）
        $ttl = 60 * 24 * 365 * 5; // 5年
        auth('memberapi')->setTTL($ttl);
        if (!$token = auth('memberapi')->claims($customClaims)->fromUser($center)) {
            return response()->json([
                'code'   => 500,
                'msg'    => '登录失败',
                'status' => 0,
                'data'   => (object)[],
            ]);
        }
        $data = [
            'access_token'  => $token,
            'token_type'    => 'bearer',
            'expires_in'    => $ttl,
            'username'      => $center->username,
        ];
        return response()->json(['code'=>0,'msg'=>'ok','data'=>$data]);
    }

    /**
     * 商家端用户注册
     * @unauthenticated
     */
    public function register(Request $request){
        $request->validate(
            [
                /**
                 * 用户名
                 * @default admin
                 */
                'username' => ['required','string','min:1'],
                /**
                 * 手机号
                 * @default 13800138000
                 */
                'phone' => ['required','string','min:1'],
                /**
                 * 密码
                 * @default 12345678
                 */
                'password' => ['required','string','min:1'],
                /**
                 * 确认密码
                 * @default 12345678
                 */
                'password_confirmation' => ['required','string','min:1'],
                /**
                 * 手机验证码
                 * @default 123456
                 */
                'verify_code' => ['required','string','min:1'],
                /**
                 * 商家唯一编码
                 * @default 12345678
                 */
                'store_code' => ['required','string','min:1','unique:stores,store_code'],
                /**
                 * 微信小程序openid
                 * @default 微信小程序openid
                 */
                'wx_openid' => ['nullable','string'],
            ],
            [
                'username.required'              => '请填写用户名',
                'phone.required'                 => '请填写手机号',
                'password.required'              => '请填写密码',
                'password_confirmation.required' => '请填写确认密码',
                'verify_code.required'           => '请填写手机验证码',
                'store_code.required'            => '请填写商家唯一编码',
                'store_code.unique'              => '商家唯一编码已存在',
            ]
        );
        $phone                 = $request->phone;
        $verify_code           = $request->verify_code;
        $password              = $request->password;
        $password_confirmation = $request->password_confirmation;
        $username              = $request->username;
        $store_code            = $request->store_code;
        $wx_openid             = $request->wx_openid;

        // 检查手机验证码是否正确
        $serv = new NoticeService();
        $res  = $serv->VerifyCode($phone, $verify_code);
        if (empty($res['data'])) {
            return returnData(500, 0, [], '验证码不正确');
        }

        $user = (new SellerService())->createToPhoneUser($phone, $password, $username);
        return response()->json([
            'code'  => 0,
            'msg'   => '注册成功'
        ]);
    }

    /**
     * 商家端用户找回密码
     * @unauthenticated
     */
    public function retpass(Request $request){
        $request->validate(
            [
                'phone'                 => ['required','string','min:1'],
                'verify_code'           => ['required','string','min:1'],
                'password'              => ['required','string','min:1'],
                'password_confirmation' => ['required','string','min:1'],
            ],
            [
                'phone.required'                 => '请填写手机号',
                'verify_code.required'           => '请填写手机验证码',
                'password.required'              => '请填写密码',
                'password_confirmation.required' => '请填写确认密码',
            ]
        );
        $phone                 = $request->phone;
        $verify_code           = $request->verify_code;
        $password              = $request->password;
        $password_confirmation = $request->password_confirmation;

        // 检查手机验证码是否正确
        $serv = new NoticeService();
        $res  = $serv->VerifyCode($phone, $verify_code);
        if (empty($res['data'])) {
            return returnData(500, 0, [], '手机验证码不正确');
        }

        $user = (new SellerService())->createToPhoneUser($phone, $password);
        return response()->json([
            'code'  => 0,
            'msg'   => '找回密码成功'
        ]);
    }

    /**
     * 退出登陆
     * @unauthenticated
     */
    public function logout(Request $request){
        auth('memberapi')->logout();
        return response()->json([
            'code'  => 0,
            'msg'   => '退出成功'
        ]);
    }


}
