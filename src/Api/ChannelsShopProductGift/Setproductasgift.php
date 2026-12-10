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

namespace WechatStoreSdk\Api\ChannelsShopProductGift;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 在售商品转赠品
 * Class Setproductasgift.
 */
final class Setproductasgift extends RpcRequest
{
    protected string $url = '/channels/ec/product/gift/onsale/set';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
