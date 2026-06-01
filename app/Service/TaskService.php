<?php
namespace App\Service;

use App\Constants\BackendCode;
use App\Exception\BackendException;
use App\Model\Admin;
use App\Model\Task;

class TaskService
{

    public function add($source,$sourceId)
    {
        return Task::firstOrCreate([
            'source' => $source,
            'source_id' => $sourceId
        ]);
    }
}
