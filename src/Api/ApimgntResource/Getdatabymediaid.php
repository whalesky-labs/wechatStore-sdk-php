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

namespace WechatStoreSdk\Api\ApimgntResource;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 通过mediaid获取数据
 * Class Getdatabymediaid.
 */
final class Getdatabymediaid extends RpcRequest
{
    protected string $url = '/channels/ec/basics/media/get';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
