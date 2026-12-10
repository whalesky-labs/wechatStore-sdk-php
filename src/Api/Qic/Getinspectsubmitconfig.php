<?php

declare(strict_types=1);
/**
 * This file is part of WeChat Shop SDK for PHP.
 *
 * @link     https://github.com/whalesky-labs/wechatStore-sdk-php
 * @document https://developers.weixin.qq.com/doc/store/shop/dev_before/guide.html
 * @contact  westng
 * @license  MIT
 */

namespace WechatStoreSdk\Api\Qic;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 查询送检配置模板信息
 * Class Getinspectsubmitconfig.
 */
final class Getinspectsubmitconfig extends RpcRequest
{
    protected string $url = '/channels/ec/qic/inspect/submitconfig/get';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
