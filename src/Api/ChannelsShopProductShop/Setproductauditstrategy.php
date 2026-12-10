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

namespace WechatStoreSdk\Api\ChannelsShopProductShop;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 设置商品上架策略
 * Class Setproductauditstrategy.
 */
final class Setproductauditstrategy extends RpcRequest
{
    protected string $url = '/channels/ec/product/auditstrategy/set';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
