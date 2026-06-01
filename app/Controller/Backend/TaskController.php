<?php

declare(strict_types=1);

namespace App\Controller\Backend;

use App\Controller\AbstractController;
use App\Model\Task;
use App\Request\TaskListRequest;
use App\Resource\TaskCollection;
use Hyperf\HttpServer\Contract\RequestInterface;
use Hyperf\HttpServer\Contract\ResponseInterface;
use Hyperf\Paginator\LengthAwarePaginator;
use Hyperf\Paginator\Paginator;
use Hyperf\View\RenderInterface;

class TaskController extends AbstractController
{

    public function index(TaskListRequest $request, ResponseInterface $response)
    {
        $data = $request->validated();
        $currentPage = intval($data['current_page'] ?? 1);
        $perPage = intval($data['per_page'] ?? 20);
        $status = intval($data['status'] ?? 0);

        $query = Task::query();
        if($status) {
            $query->where(['status'=>$status]);
        }
        $templates = $query->orderBy('created_at','desc')->forPage($currentPage,$perPage)->get();
        $total = $query->count();
        $collection = (new TaskCollection($templates))->withoutWrapping()->toArray();
        $paginator = new Paginator($collection['data'],$perPage,$currentPage);

        return $this->success([
            'list' => $paginator->getCollection(),
            'current_page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $total,
        ]);
    }

    public function pass(RequestInterface $request, ResponseInterface $response)
    {
        $id = $request->post('id');
        $previewData = $request->post('preview_data');
        $task = Task::findOrFail($id);
        $task->status = Task::STATUS_PASS;
//        $task->preview_data = json_encode($previewData);
        $task->save();

        return $this->success(new \App\Resource\Task($task));
    }

    public function refuse(RequestInterface $request, ResponseInterface $response)
    {
        $id = $request->post('id');
        $task = Task::findOrFail($id);
        $task->status = Task::STATUS_REFUSE;
        $task->save();

        return $this->success(new \App\Resource\Task($task));
    }
}
