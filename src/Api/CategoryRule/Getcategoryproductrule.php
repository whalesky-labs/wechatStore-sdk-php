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

namespace WechatStoreSdk\Api\CategoryRule;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取类目下商品发布规则
 * Class Getcategoryproductrule.
 */
final class Getcategoryproductrule extends RpcRequest
{
    protected string $url = '/shop/ec/category/getcategoryproductrule';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
