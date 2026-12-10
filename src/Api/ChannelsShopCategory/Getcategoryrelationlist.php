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

namespace WechatStoreSdk\Api\ChannelsShopCategory;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取店铺的类目权限列表
 * Class Getcategoryrelationlist.
 */
final class Getcategoryrelationlist extends RpcRequest
{
    protected string $url = '/shop/ec/category/get_category_relation_list';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
