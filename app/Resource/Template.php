<?php

namespace App\Resource;

use Hyperf\Resource\Json\JsonResource;

class Template extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'desc' => $this->desc,
            'buy_count' => $this->buy_count,
            'is_publish' => $this->is_publish,
            'task_id' => $this->task_id,
            'created_at' => $this->created_at->format('Y-m-d H:i'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i')
        ];
    }
}
