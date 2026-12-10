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

namespace WechatStoreSdk\Api\LeagueItem;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取商品推广计划列表
 * Class Listspupromotionplans.
 */
final class Listspupromotionplans extends RpcRequest
{
    protected string $url = '/channels/ec/league/promotion/plan/list';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
