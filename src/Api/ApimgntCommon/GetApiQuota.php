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
 * Name 查询API调用额度
 * Class GetApiQuota.
 */
final class GetApiQuota extends RpcRequest
{
    protected string $url = '/cgi-bin/openapi/quota/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
