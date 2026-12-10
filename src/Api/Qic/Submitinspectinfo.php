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
 * Name 绑定送检信息
 * Class Submitinspectinfo.
 */
final class Submitinspectinfo extends RpcRequest
{
    protected string $url = '/channels/ec/qic/inspect/submit';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
