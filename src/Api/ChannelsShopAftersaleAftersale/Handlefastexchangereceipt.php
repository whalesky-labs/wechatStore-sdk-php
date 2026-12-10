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
 * Name 商家处理极速换货用户退货
 * Class Handlefastexchangereceipt.
 */
final class Handlefastexchangereceipt extends RpcRequest
{
    protected string $url = '/channels/ec/aftersale/handlefastexchangereceipt';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
