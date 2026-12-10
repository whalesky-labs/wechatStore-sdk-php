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
 * Name 获取微信推送服务器IP
 * Class GetCallbackIp.
 */
final class GetCallbackIp extends RpcRequest
{
    protected string $url = '/cgi-bin/getcallbackip';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
