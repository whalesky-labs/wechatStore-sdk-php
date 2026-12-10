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
 * Name 上传国补订单发票文件
 * Class UploadInvoiceFile.
 */
final class UploadInvoiceFile extends RpcRequest
{
    protected string $url = '/channels/ec/subsidy/upload_invoice_file';

    protected string $method = 'POST';

    protected string $content_type = 'multipart/form-data';
}
