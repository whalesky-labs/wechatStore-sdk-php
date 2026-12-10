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
 * Name 商家更新补寄物流信息
 * Class Merchantupdatereshipexpress.
 */
final class Merchantupdatereshipexpress extends RpcRequest
{
    protected string $url = '/channels/ec/aftersale/merchantupdatereshipexpress';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
