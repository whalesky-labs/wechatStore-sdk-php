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
 * Name 代用户发起退差价
 * Class Refundpricediff.
 */
final class Refundpricediff extends RpcRequest
{
    protected string $url = '/channels/ec/aftersale/refundpricediff';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
