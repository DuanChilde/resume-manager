<?php

declare (strict_types=1);
namespace App\Model;

/**
 * @property int $id 
 * @property string $name 
 * @property string $desc 
 * @property string $price 
 * @property int $buy_count 
 * @property int $is_publish 
 * @property int $task_id 
 * @property \Carbon\Carbon $created_at 
 * @property \Carbon\Carbon $updated_at 
 */
class Template extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'template';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = ['id' => 'integer', 'buy_count' => 'integer', 'is_publish' => 'integer', 'task_id' => 'integer', 'created_at' => 'datetime', 'updated_at' => 'datetime'];
}