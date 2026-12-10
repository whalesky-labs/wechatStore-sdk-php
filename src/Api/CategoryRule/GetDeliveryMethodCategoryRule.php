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
 * Name 获取发货方式类目规则
 * Class GetDeliveryMethodCategoryRule.
 */
final class GetDeliveryMethodCategoryRule extends RpcRequest
{
    protected string $url = '/shop/ec/category/getcategoryrule';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
