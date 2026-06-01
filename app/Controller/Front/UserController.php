<?php

declare(strict_types=1);

namespace App\Controller\Front;

use App\Controller\AbstractController;
use App\Model\User;
use Hyperf\HttpServer\Annotation\AutoController;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use function App\auth;


class UserController extends AbstractController
{
    public function login(RequestInterface $request, ResponseInterface $response)
    {
        $platform = $request->input('platform', 'wx');
        $code = $request->input('code', '');

        switch ($platform) {
            case User::PLATFORM_WX:
                // 微信小程序
                break;
            case User::PLATFORM_ALI:
                // 支付宝小程序
                break;
        }
        // todo 获取openid
        $openid = 'duanwei';
        $user = User::query()->where(['openid'=>$openid])->first();
        if(!$user) {
            $user = new User();
            $user->openid = $openid;
            $user->nickname = $openid;
            $user->platform = $platform;
            $user->save();
        }
        $token = auth()->login($user);

        return $this->success([
            'token' => $token,
        ]);
    }
}
