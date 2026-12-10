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

namespace WechatStoreSdk\Api\SupplierAuto;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取按商品自动分配的商品列表
 * Class GetProductList.
 */
final class GetProductList extends RpcRequest
{
    protected string $url = '/channels/ec/supplier/relation/get_product_list';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
