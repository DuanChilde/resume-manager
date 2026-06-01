<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */
namespace App\Constants;

use Hyperf\Constants\AbstractConstants;
use Hyperf\Constants\Annotation\Constants;

/**
 * @Constants
 */
class BackendCode extends AbstractConstants
{
    /**
     * @Message("Server Error！")
     */
    public const SERVER_ERROR = 500;

    /**
     * @Message("管理员注册失败！")
     */
    public const ADMIN_REGISTER_FAIL = 10001;

    /**
     * @Message("管理员不存在！")
     */
    public const ADMIN_NOT_EXISTS = 10002;

    /**
     * @Message("管理员未登录！")
     */
    public const ADMIN_NOT_LOGIN = 10003;

    /**
     * @Message("模板添加失败！")
     */
    public const TEMPLATE_ADD_FAIL = 10101;

    /**
     * @Message("模板重复！")
     */
    public const TEMPLATE_ADD_REPEAT = 10102;

    /**
     * @Message("任务添加失败！")
     */
    public const TASK_ADD_FAIL = 10201;

}
