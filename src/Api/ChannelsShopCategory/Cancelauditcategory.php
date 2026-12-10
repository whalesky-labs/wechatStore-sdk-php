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
 * Name 撤销类目审核
 * Class Cancelauditcategory.
 */
final class Cancelauditcategory extends RpcRequest
{
    protected string $url = '/shop/ec/category/audit/cancel';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
