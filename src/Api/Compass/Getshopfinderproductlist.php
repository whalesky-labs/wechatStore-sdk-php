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

namespace WechatStoreSdk\Api\Compass;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取带货达人商品列表
 * Class Getshopfinderproductlist.
 */
final class Getshopfinderproductlist extends RpcRequest
{
    protected string $url = '/channels/ec/compass/shop/finder/product/list/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
