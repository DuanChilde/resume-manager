<?php
namespace App\Service;


use App\Constants\BackendCode;
use App\Exception\BackendException;
use App\Model\Task;
use App\Model\Template;

class TemplateService
{
    public function add($taskId,$name,$price,$desc='')
    {
        $template = Template::query()->where(['task_id'=>$taskId])->first();
        if(!$template) {
            $template = new Template();
            $template->task_id = $taskId;
            $template->name = $name;
            $template->price = $price;
            $template->desc = $desc;
            if(!$template->save()) {
                throw new BackendException(BackendCode::TEMPLATE_ADD_FAIL);
            }
            // 修改任务状态
            $task = Task::findOrFail($taskId);
            $task->status = 1;
            $task->save();
        } else {
            throw new BackendException(BackendCode::TEMPLATE_ADD_REPEAT);
        }

        return $template;
    }

    public function publish($id)
    {
        $template = Template::findOrFail($id);
        $template->is_publish = $template->is_publish==1 ? 0 : 1;
        $template->save();

        return $template;
    }
}
