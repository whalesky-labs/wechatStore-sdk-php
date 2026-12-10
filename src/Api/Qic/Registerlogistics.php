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
 * Name 自寄快递送检
 * Class Registerlogistics.
 */
final class Registerlogistics extends RpcRequest
{
    protected string $url = '/channels/ec/qic/inspect/register_logistics';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
