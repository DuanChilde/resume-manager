<?php

declare(strict_types=1);

namespace App\Controller;

use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;

/**
 * Class IndexController
 * @package App\Controller
 */
class IndexController
{
    public function index(RequestInterface $request, ResponseInterface $response)
    {
        $user = $request->input('user', 'Hyperf');
        $method = $request->getMethod();

        return [
            'user' => $user,
            'method' => $method,
            'md5' => md5('dw123456')
        ];
    }
}
