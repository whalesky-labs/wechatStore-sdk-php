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
 * Name 根据模板ID获取面单模板信息
 * Class EwaybillGettemplatebyid.
 */
final class EwaybillGettemplatebyid extends RpcRequest
{
    protected string $url = '/channels/ec/logistics/ewaybill/biz/template/getbyid';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
