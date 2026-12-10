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

namespace WechatStoreSdk\Api\HomepageShoptype;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取分类关联的商品ID列表
 * Class GetClassificationProductList.
 */
final class GetClassificationProductList extends RpcRequest
{
    protected string $url = '/channels/ec/store/classification/tree/product/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
