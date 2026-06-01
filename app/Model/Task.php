<?php

declare (strict_types=1);
namespace App\Model;

/**
 * @property int $id
 * @property string $source
 * @property string $source_id
 * @property int $status
 * @property string $preview_data
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Task extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'task';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['source', 'source_id', 'preview_data'];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = ['id' => 'integer', 'status' => 'integer', 'created_at' => 'datetime', 'updated_at' => 'datetime'];

    const STATUS_PENDING = 0;
    const STATUS_PASS = 1;
    const STATUS_REFUSE = 2;

    const STATUS_DESC = [
        self::STATUS_PENDING => '待处理',
        self::STATUS_PASS => '通过',
        self::STATUS_REFUSE => '拒绝',
    ];
}
