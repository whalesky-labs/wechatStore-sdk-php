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
 * Name 修改当面激活服务核验码
 * Class EwaybillUpdateCollectionInfo.
 */
final class EwaybillUpdateCollectionInfo extends RpcRequest
{
    protected string $url = '/channels/ec/logistics/ewaybill/collection/update';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
