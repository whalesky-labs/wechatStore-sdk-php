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

namespace WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 新增面单模板
 * Class EwaybillCreatetemplate.
 */
final class EwaybillCreatetemplate extends RpcRequest
{
    protected string $url = '/channels/ec/logistics/ewaybill/biz/template/create';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
