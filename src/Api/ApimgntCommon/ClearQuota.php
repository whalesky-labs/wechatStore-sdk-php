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

namespace WechatStoreSdk\Api\ApimgntCommon;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 重置API调用次数
 * Class ClearQuota.
 */
final class ClearQuota extends RpcRequest
{
    protected string $url = '/cgi-bin/clear_quota';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
