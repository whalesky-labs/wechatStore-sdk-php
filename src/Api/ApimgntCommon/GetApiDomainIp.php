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
 * Name 获取微信API服务器IP
 * Class GetApiDomainIp.
 */
final class GetApiDomainIp extends RpcRequest
{
    protected string $url = '/cgi-bin/get_api_domain_ip';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
