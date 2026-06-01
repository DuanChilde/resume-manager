<?php

declare(strict_types=1);

namespace App\Controller\Backend;

use App\Constants\BackendCode;
use App\Controller\AbstractController;
use App\Exception\BackendException;
use App\Model\Admin;
use App\Request\AdminListRequest;
use App\Request\AdminLoginRequest;
use App\Request\AdminRegisterRequest;
use App\Resource\Admin as AdminResource;
use App\Resource\AdminCollection;
use App\Service\AdminService;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Hyperf\Paginator\Paginator;
use function App\auth;
use Hyperf\Di\Annotation\Inject;


class AdminController extends AbstractController
{

    /**
     * @Inject
     * @var AdminService
     */
    private AdminService $adminService;

    public function index(AdminListRequest $request, ResponseInterface $response)
    {
        $data = $request->validated();
        $currentPage = intval($data['current_page'] ?? 1);
        $perPage = intval($data['per_page'] ?? 20);

        $query = Admin::query();
        $templates = $query->orderBy('created_at','desc')->forPage($currentPage,$perPage)->get();
        $total = $query->count();
        $collection = (new AdminCollection($templates))->withoutWrapping()->toArray();
        $paginator = new Paginator($collection['data'],$perPage,$currentPage);

        return $this->success([
            'list' => $paginator->getCollection(),
            'current_page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $total,
        ]);
    }

    public function login(AdminLoginRequest $request): \Psr\Http\Message\ResponseInterface
    {
        $data = $request->validated();
        $username = $data['username'];
        $password = $data['password'];
        /** @var Admin $admin */
        $admin = Admin::query()->where(['username'=>$username,'password'=>md5($password)])->first();
        if(!$admin) {
            throw new BackendException(BackendCode::ADMIN_NOT_EXISTS);
        }
        $token = auth()->login($admin);
        return $this->success([
            'username' => $username,
            'roles'=> ["admin"],
            'accessToken' => $token,
            'refreshToken' => '',
            'expires' =>  "2029/10/30 00:00:00"
        ]);
    }

    public function add(AdminRegisterRequest $request)
    {
        $data = $request->validated();

        $username = $data['username'];
        $password = $data['password'];

        $admin = $this->adminService->add($username,$password);
        // todo 返回值
        return $this->success($admin);
    }

    public function logout(RequestInterface $request, ResponseInterface $response)
    {
        auth()->logout();
        return $this->success();
    }

    public function view()
    {
        $id = auth()->id();
        return $this->success(new AdminResource(Admin::find($id)));
    }
}
