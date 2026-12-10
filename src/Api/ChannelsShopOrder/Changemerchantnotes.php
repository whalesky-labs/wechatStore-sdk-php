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

namespace WechatStoreSdk\Api\ChannelsShopOrder;

use WechatStoreSdk\Client\RpcRequest;

/** 修改订单备注。 */
final class Changemerchantnotes extends RpcRequest
{
    protected string $url = '/channels/ec/order/merchantnotes/update';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
