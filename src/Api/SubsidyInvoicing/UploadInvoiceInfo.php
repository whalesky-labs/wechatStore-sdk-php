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

namespace WechatStoreSdk\Api\SubsidyInvoicing;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 上传国补订单发票信息
 * Class UploadInvoiceInfo.
 */
final class UploadInvoiceInfo extends RpcRequest
{
    protected string $url = '/channels/ec/subsidy/upload_invoice_info';

    protected string $method = 'POST';

    protected string $content_type = 'multipart/form-data';
}
