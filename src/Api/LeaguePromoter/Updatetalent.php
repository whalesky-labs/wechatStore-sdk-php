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
 * Name 编辑带货者
 * Class Updatetalent.
 */
final class Updatetalent extends RpcRequest
{
    protected string $url = '/channels/ec/league/talent/update';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
