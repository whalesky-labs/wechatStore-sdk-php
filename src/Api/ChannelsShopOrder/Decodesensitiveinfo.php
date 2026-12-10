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

/** 解密订单中的详细收货信息。 */
final class Decodesensitiveinfo extends RpcRequest
{
    protected string $url = '/channels/ec/order/sensitiveinfo/decode';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
