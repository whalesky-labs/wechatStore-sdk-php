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

namespace WechatStoreSdk\Api\LeaguePromoter;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取带货者商品数据列表
 * Class Gettalentproductdata.
 */
final class Gettalentproductdata extends RpcRequest
{
    protected string $url = '/channels/ec/league/talent/getproductdatalist';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
