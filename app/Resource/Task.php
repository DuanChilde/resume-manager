<?php

namespace App\Resource;

use Hyperf\Resource\Json\JsonResource;

class Task extends JsonResource
{

    /**
     * @var \Hyperf\Contract\ConfigInterface
     */

    /**
     * Transform the resource into an array.
     *
     * @return array
     */
    public function toArray(): array
    {
        $domain = config('app_domain');
        return [
            'id' => $this->id,
            'source' => $this->source,
            'source_id' => $this->source_id,
            'preview_url' => "http://{$domain}/backend/template/view-tpl?id=".$this->id,
            'status' => $this->status,
            'status_desc' => \App\Model\Task::STATUS_DESC[$this->status],
            'created_at' => $this->created_at->format('Y-m-d H:i'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i')
        ];
    }
}
