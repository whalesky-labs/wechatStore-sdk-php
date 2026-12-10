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

namespace WechatStoreSdk\Api\ChannelsShopAftersaleGuarantee;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 商家获取保障单列表
 * Class Searchguaranteeorder.
 */
final class Searchguaranteeorder extends RpcRequest
{
    protected string $url = '/channels/ec/aftersale/searchguaranteeorder';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
