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
 * Name 获取小程序会员列表
 * Class V3WxaGetuserlist.
 */
final class V3WxaGetuserlist extends RpcRequest
{
    protected string $url = '/wxa/vip/user/list/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
