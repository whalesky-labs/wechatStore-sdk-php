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

namespace WechatStoreSdk\Api\HomepageStorewindow;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取主页展示商品列表
 * Class Getstorewindowproductlist.
 */
final class Getstorewindowproductlist extends RpcRequest
{
    protected string $url = '/channels/ec/store/window/product/list/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
