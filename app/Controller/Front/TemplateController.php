<?php

declare(strict_types=1);

namespace App\Controller\Front;

use App\Controller\AbstractController;
use App\Model\Template;
use App\Request\TemplateListRequest;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Hyperf\Paginator\Paginator;

class TemplateController extends AbstractController
{
    public function index(TemplateListRequest $request, ResponseInterface $response)
    {
        $data = $request->validated();
        $currentPage = intval($data['current_page'] ?? 1);
        $perPage = intval($data['per_page'] ?? 10);

        $query = Template::query();
        $templates= $query->where(['is_publish'=>1])->orderBy('buy_count','desc')->forPage($currentPage,$perPage)->get();
        $total = $query->count();
        $paginator = new Paginator($templates,$currentPage,$perPage);

        return $this->success([
            'list' => $paginator->getCollection(),
            'current_page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $total,
        ]);
    }
}
