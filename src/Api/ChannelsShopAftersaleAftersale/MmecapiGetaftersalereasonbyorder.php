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

namespace WechatStoreSdk\Api\ChannelsShopAftersaleAftersale;

use WechatStoreSdk\Client\RpcRequest;

/** 按订单获取可选售后原因。 */
final class MmecapiGetaftersalereasonbyorder extends RpcRequest
{
    protected string $url = '/channels/ec/aftersale/reason/getbyorder';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
