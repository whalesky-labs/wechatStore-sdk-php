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

namespace WechatStoreSdk\Api\ChannelsShopAftersaleAftersale;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 售后单兑换虚拟号
 * Class Applyvirtualtelnum.
 */
final class Applyvirtualtelnum extends RpcRequest
{
    protected string $url = '/channels/ec/aftersale/applyvirtualtelnum';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
