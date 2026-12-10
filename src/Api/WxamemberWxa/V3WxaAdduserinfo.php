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

namespace WechatStoreSdk\Api\WxamemberWxa;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 新增小程序会员信息
 * Class V3WxaAdduserinfo.
 */
final class V3WxaAdduserinfo extends RpcRequest
{
    protected string $url = '/wxa/vip/user/info/add';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
