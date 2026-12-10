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

namespace WechatStoreSdk\Generated;

use WechatStoreSdk\Client\PendingRequest;

/** This trait is generated from resources/api-manifest.json. */
trait ApiClientMethods
{
    public function acceptapply(): PendingRequest
    {
        return $this->createApiRequest('acceptapply', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Acceptapply');
    }

    public function acceptexchangereship(): PendingRequest
    {
        return $this->createApiRequest('acceptexchangereship', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Acceptexchangereship');
    }

    public function acceptorderaddressmodifyapply(): PendingRequest
    {
        return $this->createApiRequest('acceptorderaddressmodifyapply', 'WechatStoreSdk\Api\ChannelsShopOrder\Acceptorderaddressmodifyapply');
    }

    public function addaddress(): PendingRequest
    {
        return $this->createApiRequest('addaddress', 'WechatStoreSdk\Api\ChannelsShopDeliveryAddress\Addaddress');
    }

    public function addbrandlogic(): PendingRequest
    {
        return $this->createApiRequest('addbrandlogic', 'WechatStoreSdk\Api\Brand\Addbrandlogic');
    }

    public function addcategory(): PendingRequest
    {
        return $this->createApiRequest('addcategory', 'WechatStoreSdk\Api\ChannelsShopCategory\Addcategory');
    }

    public function addcomplaintmaterial(): PendingRequest
    {
        return $this->createApiRequest('addcomplaintmaterial', 'WechatStoreSdk\Api\ChannelsShopAftersaleComplaint\Addcomplaintmaterial');
    }

    public function addcomplaintproof(): PendingRequest
    {
        return $this->createApiRequest('addcomplaintproof', 'WechatStoreSdk\Api\ChannelsShopAftersaleComplaint\Addcomplaintproof');
    }

    public function addcoverlocations(): PendingRequest
    {
        return $this->createApiRequest('addcoverlocations', 'WechatStoreSdk\Api\Warehouse\Addcoverlocations');
    }

    public function addfreighttemplate(): PendingRequest
    {
        return $this->createApiRequest('addfreighttemplate', 'WechatStoreSdk\Api\ChannelsShopDeliveryMerchant\Addfreighttemplate');
    }

    public function addgiftactivity(): PendingRequest
    {
        return $this->createApiRequest('addgiftactivity', 'WechatStoreSdk\Api\ChannelsShopProductGiftactivity\Addgiftactivity');
    }

    public function addgiftproduct(): PendingRequest
    {
        return $this->createApiRequest('addgiftproduct', 'WechatStoreSdk\Api\ChannelsShopProductGift\Addgiftproduct');
    }

    public function addlimiteddiscounttask(): PendingRequest
    {
        return $this->createApiRequest('addlimiteddiscounttask', 'WechatStoreSdk\Api\ChannelsShopProductLimiteddiscounttask\Addlimiteddiscounttask');
    }

    public function addproduct(): PendingRequest
    {
        return $this->createApiRequest('addproduct', 'WechatStoreSdk\Api\ChannelsShopProductShop\Addproduct');
    }

    public function addproductthirdpartysource(): PendingRequest
    {
        return $this->createApiRequest('addproductthirdpartysource', 'WechatStoreSdk\Api\ChannelsShopProductShop\Addproductthirdpartysource');
    }

    public function applyrealnumber(): PendingRequest
    {
        return $this->createApiRequest('applyrealnumber', 'WechatStoreSdk\Api\ChannelsShopOrder\Applyrealnumber');
    }

    public function applyvirtualnumberagain(): PendingRequest
    {
        return $this->createApiRequest('applyvirtualnumberagain', 'WechatStoreSdk\Api\ChannelsShopOrder\Applyvirtualnumberagain');
    }

    public function applyvirtualtelnum(): PendingRequest
    {
        return $this->createApiRequest('applyvirtualtelnum', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Applyvirtualtelnum');
    }

    public function approvepreshipmentchangesku(): PendingRequest
    {
        return $this->createApiRequest('approvepreshipmentchangesku', 'WechatStoreSdk\Api\ChannelsShopOrder\Approvepreshipmentchangesku');
    }

    public function batchaddheadsupplieritem(): PendingRequest
    {
        return $this->createApiRequest('batchaddheadsupplieritem', 'WechatStoreSdk\Api\LeagueItem\Batchaddheadsupplieritem');
    }

    public function batchadditem(): PendingRequest
    {
        return $this->createApiRequest('batchadditem', 'WechatStoreSdk\Api\LeagueItem\Batchadditem');
    }

    public function batchgetstock(): PendingRequest
    {
        return $this->createApiRequest('batchgetstock', 'WechatStoreSdk\Api\ChannelsShopProductStock\Batchgetstock');
    }

    public function batchgetstockv2(): PendingRequest
    {
        return $this->createApiRequest('batchgetstockv2', 'WechatStoreSdk\Api\ChannelsShopProductStock\Batchgetstockv2');
    }

    public function begintimingsale(): PendingRequest
    {
        return $this->createApiRequest('begintimingsale', 'WechatStoreSdk\Api\ChannelsShopProductShop\Begintimingsale');
    }

    public function callbackCheck(): PendingRequest
    {
        return $this->createApiRequest('callbackCheck', 'WechatStoreSdk\Api\ApimgntCommon\CallbackCheck');
    }

    public function cancelauditbrandlogic(): PendingRequest
    {
        return $this->createApiRequest('cancelauditbrandlogic', 'WechatStoreSdk\Api\Brand\Cancelauditbrandlogic');
    }

    public function cancelauditcategory(): PendingRequest
    {
        return $this->createApiRequest('cancelauditcategory', 'WechatStoreSdk\Api\ChannelsShopCategory\Cancelauditcategory');
    }

    public function cancelauditproduct(): PendingRequest
    {
        return $this->createApiRequest('cancelauditproduct', 'WechatStoreSdk\Api\ChannelsShopProductShop\Cancelauditproduct');
    }

    public function cancelbackgroundapply(): PendingRequest
    {
        return $this->createApiRequest('cancelbackgroundapply', 'WechatStoreSdk\Api\HomepageBackground\Cancelbackgroundapply');
    }

    public function cancelbannerapply(): PendingRequest
    {
        return $this->createApiRequest('cancelbannerapply', 'WechatStoreSdk\Api\HomepageBanner\Cancelbannerapply');
    }

    public function canceltimingsale(): PendingRequest
    {
        return $this->createApiRequest('canceltimingsale', 'WechatStoreSdk\Api\ChannelsShopProductShop\Canceltimingsale');
    }

    public function categoryprecheck(): PendingRequest
    {
        return $this->createApiRequest('categoryprecheck', 'WechatStoreSdk\Api\ChannelsShopProductShop\Categoryprecheck');
    }

    public function changedeliveryinfo(): PendingRequest
    {
        return $this->createApiRequest('changedeliveryinfo', 'WechatStoreSdk\Api\ChannelsShopOrder\Changedeliveryinfo');
    }

    public function changemerchantnotes(): PendingRequest
    {
        return $this->createApiRequest('changemerchantnotes', 'WechatStoreSdk\Api\ChannelsShopOrder\Changemerchantnotes');
    }

    public function changeorderaddress(): PendingRequest
    {
        return $this->createApiRequest('changeorderaddress', 'WechatStoreSdk\Api\ChannelsShopOrder\Changeorderaddress');
    }

    public function changeorderprice(): PendingRequest
    {
        return $this->createApiRequest('changeorderprice', 'WechatStoreSdk\Api\ChannelsShopOrder\Changeorderprice');
    }

    public function clearApiQuota(): PendingRequest
    {
        return $this->createApiRequest('clearApiQuota', 'WechatStoreSdk\Api\ApimgntCommon\ClearApiQuota');
    }

    public function clearQuota(): PendingRequest
    {
        return $this->createApiRequest('clearQuota', 'WechatStoreSdk\Api\ApimgntCommon\ClearQuota');
    }

    public function clearQuotaByAppSecret(): PendingRequest
    {
        return $this->createApiRequest('clearQuotaByAppSecret', 'WechatStoreSdk\Api\ApimgntCommon\ClearQuotaByAppSecret');
    }

    public function cosupload(): PendingRequest
    {
        return $this->createApiRequest('cosupload', 'WechatStoreSdk\Api\Kf\Cosupload');
    }

    public function createcoupon(): PendingRequest
    {
        return $this->createApiRequest('createcoupon', 'WechatStoreSdk\Api\Coupon\Createcoupon');
    }

    public function createwarehouse(): PendingRequest
    {
        return $this->createApiRequest('createwarehouse', 'WechatStoreSdk\Api\Warehouse\Createwarehouse');
    }

    public function create_present_order(): PendingRequest
    {
        return $this->createApiRequest('create_present_order', 'WechatStoreSdk\Api\MiniandstoreCooperationGift\CreatePresentOrder');
    }

    public function decodesensitiveinfo(): PendingRequest
    {
        return $this->createApiRequest('decodesensitiveinfo', 'WechatStoreSdk\Api\ChannelsShopOrder\Decodesensitiveinfo');
    }

    public function delayvirtualnumber(): PendingRequest
    {
        return $this->createApiRequest('delayvirtualnumber', 'WechatStoreSdk\Api\ChannelsShopOrder\Delayvirtualnumber');
    }

    public function delcoverlocations(): PendingRequest
    {
        return $this->createApiRequest('delcoverlocations', 'WechatStoreSdk\Api\Warehouse\Delcoverlocations');
    }

    public function deleteaddress(): PendingRequest
    {
        return $this->createApiRequest('deleteaddress', 'WechatStoreSdk\Api\ChannelsShopDeliveryAddress\Deleteaddress');
    }

    public function deletebrandlogic(): PendingRequest
    {
        return $this->createApiRequest('deletebrandlogic', 'WechatStoreSdk\Api\Brand\Deletebrandlogic');
    }

    public function deleteGiftActivity(): PendingRequest
    {
        return $this->createApiRequest('deleteGiftActivity', 'WechatStoreSdk\Api\ChannelsShopProductGiftactivity\DeleteGiftActivity');
    }

    public function deletelimiteddiscounttask(): PendingRequest
    {
        return $this->createApiRequest('deletelimiteddiscounttask', 'WechatStoreSdk\Api\ChannelsShopProductLimiteddiscounttask\Deletelimiteddiscounttask');
    }

    public function deleteproduct(): PendingRequest
    {
        return $this->createApiRequest('deleteproduct', 'WechatStoreSdk\Api\ChannelsShopProductShop\Deleteproduct');
    }

    public function delistingproduct(): PendingRequest
    {
        return $this->createApiRequest('delistingproduct', 'WechatStoreSdk\Api\ChannelsShopProductShop\Delistingproduct');
    }

    public function delivery_compensation(): PendingRequest
    {
        return $this->createApiRequest('delivery_compensation', 'WechatStoreSdk\Api\ChannelsShopDeliveryDelivery\DeliveryCompensation');
    }

    public function dropship_assign(): PendingRequest
    {
        return $this->createApiRequest('dropship_assign', 'WechatStoreSdk\Api\SupplierOrder\DropshipAssign');
    }

    public function dropship_cancel(): PendingRequest
    {
        return $this->createApiRequest('dropship_cancel', 'WechatStoreSdk\Api\SupplierOrder\DropshipCancel');
    }

    public function dropship_get(): PendingRequest
    {
        return $this->createApiRequest('dropship_get', 'WechatStoreSdk\Api\SupplierOrder\DropshipGet');
    }

    public function dropship_list(): PendingRequest
    {
        return $this->createApiRequest('dropship_list', 'WechatStoreSdk\Api\SupplierOrder\DropshipList');
    }

    public function dropship_search(): PendingRequest
    {
        return $this->createApiRequest('dropship_search', 'WechatStoreSdk\Api\SupplierOrder\DropshipSearch');
    }

    public function eccheckqrcode(): PendingRequest
    {
        return $this->createApiRequest('eccheckqrcode', 'WechatStoreSdk\Api\FundsQrcode\Eccheckqrcode');
    }

    public function ecgetbankbynum(): PendingRequest
    {
        return $this->createApiRequest('ecgetbankbynum', 'WechatStoreSdk\Api\FundsBank\Ecgetbankbynum');
    }

    public function ecgetbanklist(): PendingRequest
    {
        return $this->createApiRequest('ecgetbanklist', 'WechatStoreSdk\Api\FundsBank\Ecgetbanklist');
    }

    public function ecgetcity(): PendingRequest
    {
        return $this->createApiRequest('ecgetcity', 'WechatStoreSdk\Api\FundsBank\Ecgetcity');
    }

    public function ecgetprovince(): PendingRequest
    {
        return $this->createApiRequest('ecgetprovince', 'WechatStoreSdk\Api\FundsBank\Ecgetprovince');
    }

    public function ecgetqrcode(): PendingRequest
    {
        return $this->createApiRequest('ecgetqrcode', 'WechatStoreSdk\Api\FundsQrcode\Ecgetqrcode');
    }

    public function ecgetsubbranch(): PendingRequest
    {
        return $this->createApiRequest('ecgetsubbranch', 'WechatStoreSdk\Api\FundsBank\Ecgetsubbranch');
    }

    public function ewaybill_addsuborder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_addsuborder', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillAddsuborder');
    }

    public function ewaybill_batchprintorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_batchprintorder', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillBatchprintorder');
    }

    public function ewaybill_cancelorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_cancelorder', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillCancelorder');
    }

    public function ewaybill_createorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_createorder', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillCreateorder');
    }

    public function ewaybill_createtemplate(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_createtemplate', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillCreatetemplate');
    }

    public function ewaybill_deltemplate(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_deltemplate', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillDeltemplate');
    }

    public function ewaybill_getacct(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_getacct', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillGetacct');
    }

    public function ewaybill_getdeliverylist(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_getdeliverylist', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillGetdeliverylist');
    }

    public function ewaybill_getorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_getorder', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillGetorder');
    }

    public function ewaybill_gettemplate(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_gettemplate', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillGettemplate');
    }

    public function ewaybill_gettemplatebyid(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_gettemplatebyid', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillGettemplatebyid');
    }

    public function ewaybill_get_template_config(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_get_template_config', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillGetTemplateConfig');
    }

    public function ewaybill_precreateorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_precreateorder', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillPrecreateorder');
    }

    public function ewaybill_printorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_printorder', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillPrintorder');
    }

    public function ewaybill_updatetemplate(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_updatetemplate', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillUpdatetemplate');
    }

    public function ewaybill_update_collection_info(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_update_collection_info', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\EwaybillUpdateCollectionInfo');
    }

    public function externalproductmapping(): PendingRequest
    {
        return $this->createApiRequest('externalproductmapping', 'WechatStoreSdk\Api\ChannelsShopProductShop\Externalproductmapping');
    }

    public function externalproductmappingnew(): PendingRequest
    {
        return $this->createApiRequest('externalproductmappingnew', 'WechatStoreSdk\Api\ChannelsShopProductShop\Externalproductmappingnew');
    }

    public function genaftersaleorder(): PendingRequest
    {
        return $this->createApiRequest('genaftersaleorder', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Genaftersaleorder');
    }

    public function getAccessToken(): PendingRequest
    {
        return $this->createApiRequest('getAccessToken', 'WechatStoreSdk\Api\ApimgntCommon\GetAccessToken');
    }

    public function getaddress(): PendingRequest
    {
        return $this->createApiRequest('getaddress', 'WechatStoreSdk\Api\ChannelsShopDeliveryAddress\Getaddress');
    }

    public function getaddresscode(): PendingRequest
    {
        return $this->createApiRequest('getaddresscode', 'WechatStoreSdk\Api\Warehouse\Getaddresscode');
    }

    public function getaddresslist(): PendingRequest
    {
        return $this->createApiRequest('getaddresslist', 'WechatStoreSdk\Api\ChannelsShopDeliveryAddress\Getaddresslist');
    }

    public function getaddressprioritysort(): PendingRequest
    {
        return $this->createApiRequest('getaddressprioritysort', 'WechatStoreSdk\Api\Warehouse\Getaddressprioritysort');
    }

    public function getaftersalelist(): PendingRequest
    {
        return $this->createApiRequest('getaftersalelist', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Getaftersalelist');
    }

    public function getaftersaleorder(): PendingRequest
    {
        return $this->createApiRequest('getaftersaleorder', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Getaftersaleorder');
    }

    public function getaftersalereason(): PendingRequest
    {
        return $this->createApiRequest('getaftersalereason', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Getaftersalereason');
    }

    public function getaftersalerejectreason(): PendingRequest
    {
        return $this->createApiRequest('getaftersalerejectreason', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Getaftersalerejectreason');
    }

    public function getallbrandslogic(): PendingRequest
    {
        return $this->createApiRequest('getallbrandslogic', 'WechatStoreSdk\Api\Brand\Getallbrandslogic');
    }

    public function getallcategory(): PendingRequest
    {
        return $this->createApiRequest('getallcategory', 'WechatStoreSdk\Api\ChannelsShopCategory\Getallcategory');
    }

    public function getApiDomainIp(): PendingRequest
    {
        return $this->createApiRequest('getApiDomainIp', 'WechatStoreSdk\Api\ApimgntCommon\GetApiDomainIp');
    }

    public function getApiQuota(): PendingRequest
    {
        return $this->createApiRequest('getApiQuota', 'WechatStoreSdk\Api\ApimgntCommon\GetApiQuota');
    }

    public function getbackground(): PendingRequest
    {
        return $this->createApiRequest('getbackground', 'WechatStoreSdk\Api\HomepageBackground\Getbackground');
    }

    public function getbalance(): PendingRequest
    {
        return $this->createApiRequest('getbalance', 'WechatStoreSdk\Api\FundsFunds\Getbalance');
    }

    public function getbankacct(): PendingRequest
    {
        return $this->createApiRequest('getbankacct', 'WechatStoreSdk\Api\FundsFunds\Getbankacct');
    }

    public function getbanner(): PendingRequest
    {
        return $this->createApiRequest('getbanner', 'WechatStoreSdk\Api\HomepageBanner\Getbanner');
    }

    public function getbizcatflowdetail(): PendingRequest
    {
        return $this->createApiRequest('getbizcatflowdetail', 'WechatStoreSdk\Api\ChannelsShopCategory\Getbizcatflowdetail');
    }

    public function getbizcatflowlist(): PendingRequest
    {
        return $this->createApiRequest('getbizcatflowlist', 'WechatStoreSdk\Api\ChannelsShopCategory\Getbizcatflowlist');
    }

    public function getbrandlistlogic(): PendingRequest
    {
        return $this->createApiRequest('getbrandlistlogic', 'WechatStoreSdk\Api\Brand\Getbrandlistlogic');
    }

    public function getbrandlogic(): PendingRequest
    {
        return $this->createApiRequest('getbrandlogic', 'WechatStoreSdk\Api\Brand\Getbrandlogic');
    }

    public function getCallbackIp(): PendingRequest
    {
        return $this->createApiRequest('getCallbackIp', 'WechatStoreSdk\Api\ApimgntCommon\GetCallbackIp');
    }

    public function getcategorydetail(): PendingRequest
    {
        return $this->createApiRequest('getcategorydetail', 'WechatStoreSdk\Api\ChannelsShopCategory\Getcategorydetail');
    }

    public function getcategoryproductrule(): PendingRequest
    {
        return $this->createApiRequest('getcategoryproductrule', 'WechatStoreSdk\Api\CategoryRule\Getcategoryproductrule');
    }

    public function getcategoryrelationdetail(): PendingRequest
    {
        return $this->createApiRequest('getcategoryrelationdetail', 'WechatStoreSdk\Api\ChannelsShopCategory\Getcategoryrelationdetail');
    }

    public function getcategoryrelationlist(): PendingRequest
    {
        return $this->createApiRequest('getcategoryrelationlist', 'WechatStoreSdk\Api\ChannelsShopCategory\Getcategoryrelationlist');
    }

    public function GetClassificationProductList(): PendingRequest
    {
        return $this->createApiRequest('GetClassificationProductList', 'WechatStoreSdk\Api\HomepageShoptype\GetClassificationProductList');
    }

    public function getclassificationtree(): PendingRequest
    {
        return $this->createApiRequest('getclassificationtree', 'WechatStoreSdk\Api\HomepageShoptype\Getclassificationtree');
    }

    public function getcomplaintorder(): PendingRequest
    {
        return $this->createApiRequest('getcomplaintorder', 'WechatStoreSdk\Api\ChannelsShopAftersaleComplaint\Getcomplaintorder');
    }

    public function getcoupon(): PendingRequest
    {
        return $this->createApiRequest('getcoupon', 'WechatStoreSdk\Api\Coupon\Getcoupon');
    }

    public function getcouponlist(): PendingRequest
    {
        return $this->createApiRequest('getcouponlist', 'WechatStoreSdk\Api\Coupon\Getcouponlist');
    }

    public function getdatabymediaid(): PendingRequest
    {
        return $this->createApiRequest('getdatabymediaid', 'WechatStoreSdk\Api\ApimgntResource\Getdatabymediaid');
    }

    public function getdeliverycompanylistnew(): PendingRequest
    {
        return $this->createApiRequest('getdeliverycompanylistnew', 'WechatStoreSdk\Api\ChannelsShopDeliveryDelivery\Getdeliverycompanylistnew');
    }

    public function getdownloadurl(): PendingRequest
    {
        return $this->createApiRequest('getdownloadurl', 'WechatStoreSdk\Api\MiniandstoreBasic\Getdownloadurl');
    }

    public function GetFavoritesCount(): PendingRequest
    {
        return $this->createApiRequest('GetFavoritesCount', 'WechatStoreSdk\Api\FavoriteShopfavorite\GetFavoritesCount');
    }

    public function getfreighttemplatedetail(): PendingRequest
    {
        return $this->createApiRequest('getfreighttemplatedetail', 'WechatStoreSdk\Api\ChannelsShopDeliveryMerchant\Getfreighttemplatedetail');
    }

    public function getfreighttemplatelist(): PendingRequest
    {
        return $this->createApiRequest('getfreighttemplatelist', 'WechatStoreSdk\Api\ChannelsShopDeliveryMerchant\Getfreighttemplatelist');
    }

    public function getfundsflowdetail(): PendingRequest
    {
        return $this->createApiRequest('getfundsflowdetail', 'WechatStoreSdk\Api\FundsFunds\Getfundsflowdetail');
    }

    public function getfundsflowlist(): PendingRequest
    {
        return $this->createApiRequest('getfundsflowlist', 'WechatStoreSdk\Api\FundsFunds\Getfundsflowlist');
    }

    public function getgiftproduct(): PendingRequest
    {
        return $this->createApiRequest('getgiftproduct', 'WechatStoreSdk\Api\ChannelsShopProductGift\Getgiftproduct');
    }

    public function getgiftproductlist(): PendingRequest
    {
        return $this->createApiRequest('getgiftproductlist', 'WechatStoreSdk\Api\ChannelsShopProductGift\Getgiftproductlist');
    }

    public function getguaranteeorder(): PendingRequest
    {
        return $this->createApiRequest('getguaranteeorder', 'WechatStoreSdk\Api\ChannelsShopAftersaleGuarantee\Getguaranteeorder');
    }

    public function getinspectconfig(): PendingRequest
    {
        return $this->createApiRequest('getinspectconfig', 'WechatStoreSdk\Api\Qic\Getinspectconfig');
    }

    public function getinspectsubmitconfig(): PendingRequest
    {
        return $this->createApiRequest('getinspectsubmitconfig', 'WechatStoreSdk\Api\Qic\Getinspectsubmitconfig');
    }

    public function getitem(): PendingRequest
    {
        return $this->createApiRequest('getitem', 'WechatStoreSdk\Api\LeagueItem\Getitem');
    }

    public function getitemlist(): PendingRequest
    {
        return $this->createApiRequest('getitemlist', 'WechatStoreSdk\Api\LeagueItem\Getitemlist');
    }

    public function getlimiteddiscounttasklist(): PendingRequest
    {
        return $this->createApiRequest('getlimiteddiscounttasklist', 'WechatStoreSdk\Api\ChannelsShopProductLimiteddiscounttask\Getlimiteddiscounttasklist');
    }

    public function GetMchTicketDetail(): PendingRequest
    {
        return $this->createApiRequest('GetMchTicketDetail', 'WechatStoreSdk\Api\Platformkf\GetMchTicketDetail');
    }

    public function GetMchTicketList(): PendingRequest
    {
        return $this->createApiRequest('GetMchTicketList', 'WechatStoreSdk\Api\Platformkf\GetMchTicketList');
    }

    public function getorder(): PendingRequest
    {
        return $this->createApiRequest('getorder', 'WechatStoreSdk\Api\ChannelsShopOrder\Getorder');
    }

    public function getorderlist(): PendingRequest
    {
        return $this->createApiRequest('getorderlist', 'WechatStoreSdk\Api\ChannelsShopOrder\Getorderlist');
    }

    public function getpresentsuborder(): PendingRequest
    {
        return $this->createApiRequest('getpresentsuborder', 'WechatStoreSdk\Api\ChannelsShopOrder\Getpresentsuborder');
    }

    public function getpreshipmentchangeskuwaithandlelist(): PendingRequest
    {
        return $this->createApiRequest('getpreshipmentchangeskuwaithandlelist', 'WechatStoreSdk\Api\ChannelsShopOrder\Getpreshipmentchangeskuwaithandlelist');
    }

    public function getproduct(): PendingRequest
    {
        return $this->createApiRequest('getproduct', 'WechatStoreSdk\Api\ChannelsShopProductShop\Getproduct');
    }

    public function getproductauditquota(): PendingRequest
    {
        return $this->createApiRequest('getproductauditquota', 'WechatStoreSdk\Api\ChannelsShopProductShop\Getproductauditquota');
    }

    public function getproductauditstrategy(): PendingRequest
    {
        return $this->createApiRequest('getproductauditstrategy', 'WechatStoreSdk\Api\ChannelsShopProductShop\Getproductauditstrategy');
    }

    public function getproducth5url(): PendingRequest
    {
        return $this->createApiRequest('getproducth5url', 'WechatStoreSdk\Api\ChannelsShopProductShop\Getproducth5url');
    }

    public function getproductlist(): PendingRequest
    {
        return $this->createApiRequest('getproductlist', 'WechatStoreSdk\Api\ChannelsShopProductShop\Getproductlist');
    }

    public function getproductqrcode(): PendingRequest
    {
        return $this->createApiRequest('getproductqrcode', 'WechatStoreSdk\Api\ChannelsShopProductShop\Getproductqrcode');
    }

    public function getproductrestrictedinfo(): PendingRequest
    {
        return $this->createApiRequest('getproductrestrictedinfo', 'WechatStoreSdk\Api\ChannelsShopProductShop\Getproductrestrictedinfo');
    }

    public function getproductscheme(): PendingRequest
    {
        return $this->createApiRequest('getproductscheme', 'WechatStoreSdk\Api\ChannelsShopProductShop\Getproductscheme');
    }

    public function getproducttaglink(): PendingRequest
    {
        return $this->createApiRequest('getproducttaglink', 'WechatStoreSdk\Api\ChannelsShopProductShop\Getproducttaglink');
    }

    public function getpromoter(): PendingRequest
    {
        return $this->createApiRequest('getpromoter', 'WechatStoreSdk\Api\LeaguePromoter\Getpromoter');
    }

    public function getpromoterlist(): PendingRequest
    {
        return $this->createApiRequest('getpromoterlist', 'WechatStoreSdk\Api\LeaguePromoter\Getpromoterlist');
    }

    public function getrealnumberviewaudit(): PendingRequest
    {
        return $this->createApiRequest('getrealnumberviewaudit', 'WechatStoreSdk\Api\ChannelsShopOrder\Getrealnumberviewaudit');
    }

    public function getRidInfo(): PendingRequest
    {
        return $this->createApiRequest('getRidInfo', 'WechatStoreSdk\Api\ApimgntCommon\GetRidInfo');
    }

    public function getserviceresult(): PendingRequest
    {
        return $this->createApiRequest('getserviceresult', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\Getserviceresult');
    }

    public function getshopfinderauthorizationlist(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderauthorizationlist', 'WechatStoreSdk\Api\Compass\Getshopfinderauthorizationlist');
    }

    public function getshopfinderlist(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderlist', 'WechatStoreSdk\Api\Compass\Getshopfinderlist');
    }

    public function getshopfinderoverall(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderoverall', 'WechatStoreSdk\Api\Compass\Getshopfinderoverall');
    }

    public function getshopfinderproductlist(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderproductlist', 'WechatStoreSdk\Api\Compass\Getshopfinderproductlist');
    }

    public function getshopfinderproductoverall(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderproductoverall', 'WechatStoreSdk\Api\Compass\Getshopfinderproductoverall');
    }

    public function getshoph5url(): PendingRequest
    {
        return $this->createApiRequest('getshoph5url', 'WechatStoreSdk\Api\Storemanage\Getshoph5url');
    }

    public function getshoplivelist(): PendingRequest
    {
        return $this->createApiRequest('getshoplivelist', 'WechatStoreSdk\Api\Compass\Getshoplivelist');
    }

    public function getshopoverall(): PendingRequest
    {
        return $this->createApiRequest('getshopoverall', 'WechatStoreSdk\Api\Compass\Getshopoverall');
    }

    public function getshopproductdata(): PendingRequest
    {
        return $this->createApiRequest('getshopproductdata', 'WechatStoreSdk\Api\Compass\Getshopproductdata');
    }

    public function getshopproductlist(): PendingRequest
    {
        return $this->createApiRequest('getshopproductlist', 'WechatStoreSdk\Api\Compass\Getshopproductlist');
    }

    public function getshopqrcode(): PendingRequest
    {
        return $this->createApiRequest('getshopqrcode', 'WechatStoreSdk\Api\Storemanage\Getshopqrcode');
    }

    public function getshopsaleprofiledata(): PendingRequest
    {
        return $this->createApiRequest('getshopsaleprofiledata', 'WechatStoreSdk\Api\Compass\Getshopsaleprofiledata');
    }

    public function getshoptaglink(): PendingRequest
    {
        return $this->createApiRequest('getshoptaglink', 'WechatStoreSdk\Api\Storemanage\Getshoptaglink');
    }

    public function getStableAccessToken(): PendingRequest
    {
        return $this->createApiRequest('getStableAccessToken', 'WechatStoreSdk\Api\ApimgntCommon\GetStableAccessToken');
    }

    public function getstock(): PendingRequest
    {
        return $this->createApiRequest('getstock', 'WechatStoreSdk\Api\ChannelsShopProductStock\Getstock');
    }

    public function getstockflow(): PendingRequest
    {
        return $this->createApiRequest('getstockflow', 'WechatStoreSdk\Api\ChannelsShopProductStock\Getstockflow');
    }

    public function getstorewindowproductlist(): PendingRequest
    {
        return $this->createApiRequest('getstorewindowproductlist', 'WechatStoreSdk\Api\HomepageStorewindow\Getstorewindowproductlist');
    }

    public function gettalentproductdata(): PendingRequest
    {
        return $this->createApiRequest('gettalentproductdata', 'WechatStoreSdk\Api\LeaguePromoter\Gettalentproductdata');
    }

    public function GetTicketClassConfig(): PendingRequest
    {
        return $this->createApiRequest('GetTicketClassConfig', 'WechatStoreSdk\Api\Platformkf\GetTicketClassConfig');
    }

    public function getusercoupon(): PendingRequest
    {
        return $this->createApiRequest('getusercoupon', 'WechatStoreSdk\Api\Coupon\Getusercoupon');
    }

    public function getusercouponlist(): PendingRequest
    {
        return $this->createApiRequest('getusercouponlist', 'WechatStoreSdk\Api\Coupon\Getusercouponlist');
    }

    public function getuserinfo(): PendingRequest
    {
        return $this->createApiRequest('getuserinfo', 'WechatStoreSdk\Api\Vip\Getuserinfo');
    }

    public function getuserlist(): PendingRequest
    {
        return $this->createApiRequest('getuserlist', 'WechatStoreSdk\Api\Vip\Getuserlist');
    }

    public function getuserscoreflowrecord(): PendingRequest
    {
        return $this->createApiRequest('getuserscoreflowrecord', 'WechatStoreSdk\Api\Vip\Getuserscoreflowrecord');
    }

    public function getvalidbrandlistlogic(): PendingRequest
    {
        return $this->createApiRequest('getvalidbrandlistlogic', 'WechatStoreSdk\Api\Brand\Getvalidbrandlistlogic');
    }

    public function getvipuserscore(): PendingRequest
    {
        return $this->createApiRequest('getvipuserscore', 'WechatStoreSdk\Api\Vip\Getvipuserscore');
    }

    public function getwarehouse(): PendingRequest
    {
        return $this->createApiRequest('getwarehouse', 'WechatStoreSdk\Api\Warehouse\Getwarehouse');
    }

    public function getwarehouselist(): PendingRequest
    {
        return $this->createApiRequest('getwarehouselist', 'WechatStoreSdk\Api\Warehouse\Getwarehouselist');
    }

    public function getwarehousestock(): PendingRequest
    {
        return $this->createApiRequest('getwarehousestock', 'WechatStoreSdk\Api\Warehouse\Getwarehousestock');
    }

    public function getwithdrawdetail(): PendingRequest
    {
        return $this->createApiRequest('getwithdrawdetail', 'WechatStoreSdk\Api\FundsFunds\Getwithdrawdetail');
    }

    public function getwithdrawlist(): PendingRequest
    {
        return $this->createApiRequest('getwithdrawlist', 'WechatStoreSdk\Api\FundsFunds\Getwithdrawlist');
    }

    public function get_activity(): PendingRequest
    {
        return $this->createApiRequest('get_activity', 'WechatStoreSdk\Api\MiniandstoreCooperationGift\GetActivity');
    }

    public function get_category_rule(): PendingRequest
    {
        return $this->createApiRequest('get_category_rule', 'WechatStoreSdk\Api\CategoryRule\GetCategoryRule');
    }

    public function get_delivery_method_category_rule(): PendingRequest
    {
        return $this->createApiRequest('get_delivery_method_category_rule', 'WechatStoreSdk\Api\CategoryRule\GetDeliveryMethodCategoryRule');
    }

    public function get_distribution(): PendingRequest
    {
        return $this->createApiRequest('get_distribution', 'WechatStoreSdk\Api\SupplierAuto\GetDistribution');
    }

    public function get_present(): PendingRequest
    {
        return $this->createApiRequest('get_present', 'WechatStoreSdk\Api\MiniandstoreCooperationGift\GetPresent');
    }

    public function get_present_list(): PendingRequest
    {
        return $this->createApiRequest('get_present_list', 'WechatStoreSdk\Api\MiniandstoreCooperationGift\GetPresentList');
    }

    public function get_print_content_supplier(): PendingRequest
    {
        return $this->createApiRequest('get_print_content_supplier', 'WechatStoreSdk\Api\ChannelsShopDeliveryEwaybill\GetPrintContentSupplier');
    }

    public function get_product_default_distribution(): PendingRequest
    {
        return $this->createApiRequest('get_product_default_distribution', 'WechatStoreSdk\Api\SupplierAuto\GetProductDefaultDistribution');
    }

    public function get_product_list(): PendingRequest
    {
        return $this->createApiRequest('get_product_list', 'WechatStoreSdk\Api\SupplierAuto\GetProductList');
    }

    public function get_receiver_order_list(): PendingRequest
    {
        return $this->createApiRequest('get_receiver_order_list', 'WechatStoreSdk\Api\MiniandstoreCooperationGift\GetReceiverOrderList');
    }

    public function get_supplier_list(): PendingRequest
    {
        return $this->createApiRequest('get_supplier_list', 'WechatStoreSdk\Api\SupplierRelation\GetSupplierList');
    }

    public function handlefastexchangereceipt(): PendingRequest
    {
        return $this->createApiRequest('handlefastexchangereceipt', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Handlefastexchangereceipt');
    }

    public function hidestorewindowproduct(): PendingRequest
    {
        return $this->createApiRequest('hidestorewindowproduct', 'WechatStoreSdk\Api\HomepageStorewindow\Hidestorewindowproduct');
    }

    public function img_upload(): PendingRequest
    {
        return $this->createApiRequest('img_upload', 'WechatStoreSdk\Api\ApimgntResource\ImgUpload');
    }

    public function img_uploadv2(): PendingRequest
    {
        return $this->createApiRequest('img_uploadv2', 'WechatStoreSdk\Api\ApimgntResource\ImgUploadv2');
    }

    public function invite_supplier(): PendingRequest
    {
        return $this->createApiRequest('invite_supplier', 'WechatStoreSdk\Api\SupplierRelation\InviteSupplier');
    }

    public function listingproduct(): PendingRequest
    {
        return $this->createApiRequest('listingproduct', 'WechatStoreSdk\Api\ChannelsShopProductShop\Listingproduct');
    }

    public function listorderflow(): PendingRequest
    {
        return $this->createApiRequest('listorderflow', 'WechatStoreSdk\Api\FundsFunds\Listorderflow');
    }

    public function listspupromotionplans(): PendingRequest
    {
        return $this->createApiRequest('listspupromotionplans', 'WechatStoreSdk\Api\LeagueItem\Listspupromotionplans');
    }

    public function listspupromotiontalents(): PendingRequest
    {
        return $this->createApiRequest('listspupromotiontalents', 'WechatStoreSdk\Api\LeagueItem\Listspupromotiontalents');
    }

    public function list_present_activity(): PendingRequest
    {
        return $this->createApiRequest('list_present_activity', 'WechatStoreSdk\Api\MiniandstoreCooperationGift\ListPresentActivity');
    }

    public function merchantacceptguarantee(): PendingRequest
    {
        return $this->createApiRequest('merchantacceptguarantee', 'WechatStoreSdk\Api\ChannelsShopAftersaleGuarantee\Merchantacceptguarantee');
    }

    public function merchantmodifyguarantee(): PendingRequest
    {
        return $this->createApiRequest('merchantmodifyguarantee', 'WechatStoreSdk\Api\ChannelsShopAftersaleGuarantee\Merchantmodifyguarantee');
    }

    public function merchantproofguarantee(): PendingRequest
    {
        return $this->createApiRequest('merchantproofguarantee', 'WechatStoreSdk\Api\ChannelsShopAftersaleGuarantee\Merchantproofguarantee');
    }

    public function merchantrefuseguarantee(): PendingRequest
    {
        return $this->createApiRequest('merchantrefuseguarantee', 'WechatStoreSdk\Api\ChannelsShopAftersaleGuarantee\Merchantrefuseguarantee');
    }

    public function merchantreship(): PendingRequest
    {
        return $this->createApiRequest('merchantreship', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Merchantreship');
    }

    public function merchantupdateaftersale(): PendingRequest
    {
        return $this->createApiRequest('merchantupdateaftersale', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Merchantupdateaftersale');
    }

    public function merchantupdatereshipexpress(): PendingRequest
    {
        return $this->createApiRequest('merchantupdatereshipexpress', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Merchantupdatereshipexpress');
    }

    public function mmecapi_basicinfo(): PendingRequest
    {
        return $this->createApiRequest('mmecapi_basicinfo', 'WechatStoreSdk\Api\Storemanage\MmecapiBasicinfo');
    }

    public function mmecapi_getaftersalereasonbyorder(): PendingRequest
    {
        return $this->createApiRequest('mmecapi_getaftersalereasonbyorder', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\MmecapiGetaftersalereasonbyorder');
    }

    public function mmecapi_getexchangeableskulist(): PendingRequest
    {
        return $this->createApiRequest('mmecapi_getexchangeableskulist', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\MmecapiGetexchangeableskulist');
    }

    public function mmecapi_syncworkorder(): PendingRequest
    {
        return $this->createApiRequest('mmecapi_syncworkorder', 'WechatStoreSdk\Api\ChannelsShopAftersaleComplaint\MmecapiSyncworkorder');
    }

    public function OperateMchTicket(): PendingRequest
    {
        return $this->createApiRequest('OperateMchTicket', 'WechatStoreSdk\Api\Platformkf\OperateMchTicket');
    }

    public function presentnote(): PendingRequest
    {
        return $this->createApiRequest('presentnote', 'WechatStoreSdk\Api\ChannelsShopOrder\Presentnote');
    }

    public function printinspectcode(): PendingRequest
    {
        return $this->createApiRequest('printinspectcode', 'WechatStoreSdk\Api\Qic\Printinspectcode');
    }

    public function privatenumberaddphone(): PendingRequest
    {
        return $this->createApiRequest('privatenumberaddphone', 'WechatStoreSdk\Api\ChannelsShopOrder\Privatenumberaddphone');
    }

    public function PrivateNumberGetShopPhone(): PendingRequest
    {
        return $this->createApiRequest('PrivateNumberGetShopPhone', 'WechatStoreSdk\Api\ChannelsShopOrder\PrivateNumberGetShopPhone');
    }

    public function privatenumbersendverifycode(): PendingRequest
    {
        return $this->createApiRequest('privatenumbersendverifycode', 'WechatStoreSdk\Api\ChannelsShopOrder\Privatenumbersendverifycode');
    }

    public function productbrandrecommend(): PendingRequest
    {
        return $this->createApiRequest('productbrandrecommend', 'WechatStoreSdk\Api\ChannelsShopProductShop\Productbrandrecommend');
    }

    public function product_classify(): PendingRequest
    {
        return $this->createApiRequest('product_classify', 'WechatStoreSdk\Api\ChannelsShopProductShop\ProductClassify');
    }

    public function pullshopuserbookinglist(): PendingRequest
    {
        return $this->createApiRequest('pullshopuserbookinglist', 'WechatStoreSdk\Api\ChannelsShopOrder\Pullshopuserbookinglist');
    }

    public function qualificationupload(): PendingRequest
    {
        return $this->createApiRequest('qualificationupload', 'WechatStoreSdk\Api\ApimgntResource\Qualificationupload');
    }

    public function querydeliverynegotiation(): PendingRequest
    {
        return $this->createApiRequest('querydeliverynegotiation', 'WechatStoreSdk\Api\ChannelsShopOrder\Querydeliverynegotiation');
    }

    public function query_invoicing_info(): PendingRequest
    {
        return $this->createApiRequest('query_invoicing_info', 'WechatStoreSdk\Api\SubsidyInvoicing\QueryInvoicingInfo');
    }

    public function refundpricediff(): PendingRequest
    {
        return $this->createApiRequest('refundpricediff', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Refundpricediff');
    }

    public function registerlogistics(): PendingRequest
    {
        return $this->createApiRequest('registerlogistics', 'WechatStoreSdk\Api\Qic\Registerlogistics');
    }

    public function rejectapply(): PendingRequest
    {
        return $this->createApiRequest('rejectapply', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Rejectapply');
    }

    public function rejectexchangereship(): PendingRequest
    {
        return $this->createApiRequest('rejectexchangereship', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Rejectexchangereship');
    }

    public function rejectorderaddressmodifyapply(): PendingRequest
    {
        return $this->createApiRequest('rejectorderaddressmodifyapply', 'WechatStoreSdk\Api\ChannelsShopOrder\Rejectorderaddressmodifyapply');
    }

    public function rejectpreshipmentchangesku(): PendingRequest
    {
        return $this->createApiRequest('rejectpreshipmentchangesku', 'WechatStoreSdk\Api\ChannelsShopOrder\Rejectpreshipmentchangesku');
    }

    public function removebackground(): PendingRequest
    {
        return $this->createApiRequest('removebackground', 'WechatStoreSdk\Api\HomepageBackground\Removebackground');
    }

    public function removebanner(): PendingRequest
    {
        return $this->createApiRequest('removebanner', 'WechatStoreSdk\Api\HomepageBanner\Removebanner');
    }

    public function reorderstorewindowproduct(): PendingRequest
    {
        return $this->createApiRequest('reorderstorewindowproduct', 'WechatStoreSdk\Api\HomepageStorewindow\Reorderstorewindowproduct');
    }

    public function searchguaranteeorder(): PendingRequest
    {
        return $this->createApiRequest('searchguaranteeorder', 'WechatStoreSdk\Api\ChannelsShopAftersaleGuarantee\Searchguaranteeorder');
    }

    public function searchorder(): PendingRequest
    {
        return $this->createApiRequest('searchorder', 'WechatStoreSdk\Api\ChannelsShopOrder\Searchorder');
    }

    public function senddelivery(): PendingRequest
    {
        return $this->createApiRequest('senddelivery', 'WechatStoreSdk\Api\ChannelsShopDeliveryDelivery\Senddelivery');
    }

    public function sendmsg(): PendingRequest
    {
        return $this->createApiRequest('sendmsg', 'WechatStoreSdk\Api\Kf\Sendmsg');
    }

    public function setaddressprioritysort(): PendingRequest
    {
        return $this->createApiRequest('setaddressprioritysort', 'WechatStoreSdk\Api\Warehouse\Setaddressprioritysort');
    }

    public function setbankacct(): PendingRequest
    {
        return $this->createApiRequest('setbankacct', 'WechatStoreSdk\Api\FundsFunds\Setbankacct');
    }

    public function setblindboxitem(): PendingRequest
    {
        return $this->createApiRequest('setblindboxitem', 'WechatStoreSdk\Api\ChannelsShopOrder\Setblindboxitem');
    }

    public function setproductasgift(): PendingRequest
    {
        return $this->createApiRequest('setproductasgift', 'WechatStoreSdk\Api\ChannelsShopProductGift\Setproductasgift');
    }

    public function setproductauditstrategy(): PendingRequest
    {
        return $this->createApiRequest('setproductauditstrategy', 'WechatStoreSdk\Api\ChannelsShopProductShop\Setproductauditstrategy');
    }

    public function settopstorewindowproduct(): PendingRequest
    {
        return $this->createApiRequest('settopstorewindowproduct', 'WechatStoreSdk\Api\HomepageStorewindow\Settopstorewindowproduct');
    }

    public function set_all_distribution(): PendingRequest
    {
        return $this->createApiRequest('set_all_distribution', 'WechatStoreSdk\Api\SupplierAuto\SetAllDistribution');
    }

    public function set_manually_distribution(): PendingRequest
    {
        return $this->createApiRequest('set_manually_distribution', 'WechatStoreSdk\Api\SupplierAuto\SetManuallyDistribution');
    }

    public function set_present_receiver(): PendingRequest
    {
        return $this->createApiRequest('set_present_receiver', 'WechatStoreSdk\Api\MiniandstoreCooperationGift\SetPresentReceiver');
    }

    public function set_present_wishmessage(): PendingRequest
    {
        return $this->createApiRequest('set_present_wishmessage', 'WechatStoreSdk\Api\MiniandstoreCooperationGift\SetPresentWishmessage');
    }

    public function set_product_distribution(): PendingRequest
    {
        return $this->createApiRequest('set_product_distribution', 'WechatStoreSdk\Api\SupplierAuto\SetProductDistribution');
    }

    public function shop_get_wecom_openid(): PendingRequest
    {
        return $this->createApiRequest('shop_get_wecom_openid', 'WechatStoreSdk\Api\Wecom\ShopGetWecomOpenid');
    }

    public function stopgiftactivity(): PendingRequest
    {
        return $this->createApiRequest('stopgiftactivity', 'WechatStoreSdk\Api\ChannelsShopProductGiftactivity\Stopgiftactivity');
    }

    public function stoplimiteddiscounttask(): PendingRequest
    {
        return $this->createApiRequest('stoplimiteddiscounttask', 'WechatStoreSdk\Api\ChannelsShopProductLimiteddiscounttask\Stoplimiteddiscounttask');
    }

    public function submitbackgroundapply(): PendingRequest
    {
        return $this->createApiRequest('submitbackgroundapply', 'WechatStoreSdk\Api\HomepageBackground\Submitbackgroundapply');
    }

    public function submitbannerapply(): PendingRequest
    {
        return $this->createApiRequest('submitbannerapply', 'WechatStoreSdk\Api\HomepageBanner\Submitbannerapply');
    }

    public function submitdeliverynegotiation(): PendingRequest
    {
        return $this->createApiRequest('submitdeliverynegotiation', 'WechatStoreSdk\Api\ChannelsShopOrder\Submitdeliverynegotiation');
    }

    public function submitfreshinspectinfo(): PendingRequest
    {
        return $this->createApiRequest('submitfreshinspectinfo', 'WechatStoreSdk\Api\ChannelsShopOrder\Submitfreshinspectinfo');
    }

    public function submitinspectinfo(): PendingRequest
    {
        return $this->createApiRequest('submitinspectinfo', 'WechatStoreSdk\Api\Qic\Submitinspectinfo');
    }

    public function submitwithdraw(): PendingRequest
    {
        return $this->createApiRequest('submitwithdraw', 'WechatStoreSdk\Api\FundsFunds\Submitwithdraw');
    }

    public function supplyorder_get(): PendingRequest
    {
        return $this->createApiRequest('supplyorder_get', 'WechatStoreSdk\Api\Supply\SupplyorderGet');
    }

    public function supplyorder_list(): PendingRequest
    {
        return $this->createApiRequest('supplyorder_list', 'WechatStoreSdk\Api\Supply\SupplyorderList');
    }

    public function supplyorder_search(): PendingRequest
    {
        return $this->createApiRequest('supplyorder_search', 'WechatStoreSdk\Api\Supply\SupplyorderSearch');
    }

    public function updateaddress(): PendingRequest
    {
        return $this->createApiRequest('updateaddress', 'WechatStoreSdk\Api\ChannelsShopDeliveryAddress\Updateaddress');
    }

    public function updatebrandlogic(): PendingRequest
    {
        return $this->createApiRequest('updatebrandlogic', 'WechatStoreSdk\Api\Brand\Updatebrandlogic');
    }

    public function updatecoupon(): PendingRequest
    {
        return $this->createApiRequest('updatecoupon', 'WechatStoreSdk\Api\Coupon\Updatecoupon');
    }

    public function updatecouponstatus(): PendingRequest
    {
        return $this->createApiRequest('updatecouponstatus', 'WechatStoreSdk\Api\Coupon\Updatecouponstatus');
    }

    public function updatefreighttemplate(): PendingRequest
    {
        return $this->createApiRequest('updatefreighttemplate', 'WechatStoreSdk\Api\ChannelsShopDeliveryMerchant\Updatefreighttemplate');
    }

    public function updategiftproduct(): PendingRequest
    {
        return $this->createApiRequest('updategiftproduct', 'WechatStoreSdk\Api\ChannelsShopProductGift\Updategiftproduct');
    }

    public function updategiftstock(): PendingRequest
    {
        return $this->createApiRequest('updategiftstock', 'WechatStoreSdk\Api\ChannelsShopProductGift\Updategiftstock');
    }

    public function updatelimiteddiscounttask(): PendingRequest
    {
        return $this->createApiRequest('updatelimiteddiscounttask', 'WechatStoreSdk\Api\ChannelsShopProductLimiteddiscounttask\Updatelimiteddiscounttask');
    }

    public function updateproduct(): PendingRequest
    {
        return $this->createApiRequest('updateproduct', 'WechatStoreSdk\Api\ChannelsShopProductShop\Updateproduct');
    }

    public function updateproductauditfree(): PendingRequest
    {
        return $this->createApiRequest('updateproductauditfree', 'WechatStoreSdk\Api\ChannelsShopProductShop\Updateproductauditfree');
    }

    public function updatestock(): PendingRequest
    {
        return $this->createApiRequest('updatestock', 'WechatStoreSdk\Api\ChannelsShopProductStock\Updatestock');
    }

    public function updatetalent(): PendingRequest
    {
        return $this->createApiRequest('updatetalent', 'WechatStoreSdk\Api\LeaguePromoter\Updatetalent');
    }

    public function updatewarehousedetail(): PendingRequest
    {
        return $this->createApiRequest('updatewarehousedetail', 'WechatStoreSdk\Api\Warehouse\Updatewarehousedetail');
    }

    public function updatewarehousestock(): PendingRequest
    {
        return $this->createApiRequest('updatewarehousestock', 'WechatStoreSdk\Api\Warehouse\Updatewarehousestock');
    }

    public function upditem(): PendingRequest
    {
        return $this->createApiRequest('upditem', 'WechatStoreSdk\Api\LeagueItem\Upditem');
    }

    public function uploadec(): PendingRequest
    {
        return $this->createApiRequest('uploadec', 'WechatStoreSdk\Api\MiniandstoreBasic\Uploadec');
    }

    public function uploadrefundcertificate(): PendingRequest
    {
        return $this->createApiRequest('uploadrefundcertificate', 'WechatStoreSdk\Api\ChannelsShopAftersaleAftersale\Uploadrefundcertificate');
    }

    public function upload_invoice_file(): PendingRequest
    {
        return $this->createApiRequest('upload_invoice_file', 'WechatStoreSdk\Api\SubsidyInvoicing\UploadInvoiceFile');
    }

    public function upload_invoice_info(): PendingRequest
    {
        return $this->createApiRequest('upload_invoice_info', 'WechatStoreSdk\Api\SubsidyInvoicing\UploadInvoiceInfo');
    }

    public function v3_getwxainfo(): PendingRequest
    {
        return $this->createApiRequest('v3_getwxainfo', 'WechatStoreSdk\Api\WxamemberShop\V3Getwxainfo');
    }

    public function v3_wxa_adduserinfo(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_adduserinfo', 'WechatStoreSdk\Api\WxamemberWxa\V3WxaAdduserinfo');
    }

    public function v3_wxa_deluserinfo(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_deluserinfo', 'WechatStoreSdk\Api\WxamemberWxa\V3WxaDeluserinfo');
    }

    public function v3_wxa_getshoplist(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_getshoplist', 'WechatStoreSdk\Api\WxamemberWxa\V3WxaGetshoplist');
    }

    public function v3_wxa_getuserinfo(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_getuserinfo', 'WechatStoreSdk\Api\WxamemberWxa\V3WxaGetuserinfo');
    }

    public function v3_wxa_getuserlist(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_getuserlist', 'WechatStoreSdk\Api\WxamemberWxa\V3WxaGetuserlist');
    }

    public function v3_wxa_updateuserinfo(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_updateuserinfo', 'WechatStoreSdk\Api\WxamemberWxa\V3WxaUpdateuserinfo');
    }

    public function video_finishupload(): PendingRequest
    {
        return $this->createApiRequest('video_finishupload', 'WechatStoreSdk\Api\ApimgntResource\VideoFinishupload');
    }

    public function video_getplayinfo(): PendingRequest
    {
        return $this->createApiRequest('video_getplayinfo', 'WechatStoreSdk\Api\ApimgntResource\VideoGetplayinfo');
    }

    public function video_initupload(): PendingRequest
    {
        return $this->createApiRequest('video_initupload', 'WechatStoreSdk\Api\ApimgntResource\VideoInitupload');
    }

    public function video_uploadpart(): PendingRequest
    {
        return $this->createApiRequest('video_uploadpart', 'WechatStoreSdk\Api\ApimgntResource\VideoUploadpart');
    }

    abstract protected function createApiRequest(string $apiName, string $requestClass): PendingRequest;
}
