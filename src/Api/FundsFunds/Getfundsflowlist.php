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

namespace WechatStoreSdk\Api\FundsFunds;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取资金流水列表
 * Class Getfundsflowlist.
 */
final class Getfundsflowlist extends RpcRequest
{
    protected string $url = '/channels/ec/funds/getfundsflowlist';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
