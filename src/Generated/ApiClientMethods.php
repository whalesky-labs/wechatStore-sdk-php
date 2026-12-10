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
        return $this->createApiRequest('acceptapply');
    }

    public function acceptexchangereship(): PendingRequest
    {
        return $this->createApiRequest('acceptexchangereship');
    }

    public function acceptorderaddressmodifyapply(): PendingRequest
    {
        return $this->createApiRequest('acceptorderaddressmodifyapply');
    }

    public function addaddress(): PendingRequest
    {
        return $this->createApiRequest('addaddress');
    }

    public function addbrandlogic(): PendingRequest
    {
        return $this->createApiRequest('addbrandlogic');
    }

    public function addcategory(): PendingRequest
    {
        return $this->createApiRequest('addcategory');
    }

    public function addcomplaintmaterial(): PendingRequest
    {
        return $this->createApiRequest('addcomplaintmaterial');
    }

    public function addcomplaintproof(): PendingRequest
    {
        return $this->createApiRequest('addcomplaintproof');
    }

    public function addcoverlocations(): PendingRequest
    {
        return $this->createApiRequest('addcoverlocations');
    }

    public function addfreighttemplate(): PendingRequest
    {
        return $this->createApiRequest('addfreighttemplate');
    }

    public function addgiftactivity(): PendingRequest
    {
        return $this->createApiRequest('addgiftactivity');
    }

    public function addgiftproduct(): PendingRequest
    {
        return $this->createApiRequest('addgiftproduct');
    }

    public function addlimiteddiscounttask(): PendingRequest
    {
        return $this->createApiRequest('addlimiteddiscounttask');
    }

    public function addproduct(): PendingRequest
    {
        return $this->createApiRequest('addproduct');
    }

    public function addproductthirdpartysource(): PendingRequest
    {
        return $this->createApiRequest('addproductthirdpartysource');
    }

    public function applyrealnumber(): PendingRequest
    {
        return $this->createApiRequest('applyrealnumber');
    }

    public function applyvirtualnumberagain(): PendingRequest
    {
        return $this->createApiRequest('applyvirtualnumberagain');
    }

    public function applyvirtualtelnum(): PendingRequest
    {
        return $this->createApiRequest('applyvirtualtelnum');
    }

    public function approvepreshipmentchangesku(): PendingRequest
    {
        return $this->createApiRequest('approvepreshipmentchangesku');
    }

    public function batchaddheadsupplieritem(): PendingRequest
    {
        return $this->createApiRequest('batchaddheadsupplieritem');
    }

    public function batchadditem(): PendingRequest
    {
        return $this->createApiRequest('batchadditem');
    }

    public function batchgetstock(): PendingRequest
    {
        return $this->createApiRequest('batchgetstock');
    }

    public function batchgetstockv2(): PendingRequest
    {
        return $this->createApiRequest('batchgetstockv2');
    }

    public function begintimingsale(): PendingRequest
    {
        return $this->createApiRequest('begintimingsale');
    }

    public function callbackCheck(): PendingRequest
    {
        return $this->createApiRequest('callbackCheck');
    }

    public function cancelauditbrandlogic(): PendingRequest
    {
        return $this->createApiRequest('cancelauditbrandlogic');
    }

    public function cancelauditcategory(): PendingRequest
    {
        return $this->createApiRequest('cancelauditcategory');
    }

    public function cancelauditproduct(): PendingRequest
    {
        return $this->createApiRequest('cancelauditproduct');
    }

    public function cancelbackgroundapply(): PendingRequest
    {
        return $this->createApiRequest('cancelbackgroundapply');
    }

    public function cancelbannerapply(): PendingRequest
    {
        return $this->createApiRequest('cancelbannerapply');
    }

    public function canceltimingsale(): PendingRequest
    {
        return $this->createApiRequest('canceltimingsale');
    }

    public function categoryprecheck(): PendingRequest
    {
        return $this->createApiRequest('categoryprecheck');
    }

    public function changedeliveryinfo(): PendingRequest
    {
        return $this->createApiRequest('changedeliveryinfo');
    }

    public function changemerchantnotes(): PendingRequest
    {
        return $this->createApiRequest('changemerchantnotes');
    }

    public function changeorderaddress(): PendingRequest
    {
        return $this->createApiRequest('changeorderaddress');
    }

    public function changeorderprice(): PendingRequest
    {
        return $this->createApiRequest('changeorderprice');
    }

    public function clearApiQuota(): PendingRequest
    {
        return $this->createApiRequest('clearApiQuota');
    }

    public function clearQuota(): PendingRequest
    {
        return $this->createApiRequest('clearQuota');
    }

    public function clearQuotaByAppSecret(): PendingRequest
    {
        return $this->createApiRequest('clearQuotaByAppSecret');
    }

    public function cosupload(): PendingRequest
    {
        return $this->createApiRequest('cosupload');
    }

    public function createcoupon(): PendingRequest
    {
        return $this->createApiRequest('createcoupon');
    }

    public function createwarehouse(): PendingRequest
    {
        return $this->createApiRequest('createwarehouse');
    }

    public function create_present_order(): PendingRequest
    {
        return $this->createApiRequest('create_present_order');
    }

    public function decodesensitiveinfo(): PendingRequest
    {
        return $this->createApiRequest('decodesensitiveinfo');
    }

    public function delayvirtualnumber(): PendingRequest
    {
        return $this->createApiRequest('delayvirtualnumber');
    }

    public function delcoverlocations(): PendingRequest
    {
        return $this->createApiRequest('delcoverlocations');
    }

    public function deleteaddress(): PendingRequest
    {
        return $this->createApiRequest('deleteaddress');
    }

    public function deletebrandlogic(): PendingRequest
    {
        return $this->createApiRequest('deletebrandlogic');
    }

    public function deleteGiftActivity(): PendingRequest
    {
        return $this->createApiRequest('deleteGiftActivity');
    }

    public function deletelimiteddiscounttask(): PendingRequest
    {
        return $this->createApiRequest('deletelimiteddiscounttask');
    }

    public function deleteproduct(): PendingRequest
    {
        return $this->createApiRequest('deleteproduct');
    }

    public function delistingproduct(): PendingRequest
    {
        return $this->createApiRequest('delistingproduct');
    }

    public function delivery_compensation(): PendingRequest
    {
        return $this->createApiRequest('delivery_compensation');
    }

    public function dropship_assign(): PendingRequest
    {
        return $this->createApiRequest('dropship_assign');
    }

    public function dropship_cancel(): PendingRequest
    {
        return $this->createApiRequest('dropship_cancel');
    }

    public function dropship_get(): PendingRequest
    {
        return $this->createApiRequest('dropship_get');
    }

    public function dropship_list(): PendingRequest
    {
        return $this->createApiRequest('dropship_list');
    }

    public function dropship_search(): PendingRequest
    {
        return $this->createApiRequest('dropship_search');
    }

    public function eccheckqrcode(): PendingRequest
    {
        return $this->createApiRequest('eccheckqrcode');
    }

    public function ecgetbankbynum(): PendingRequest
    {
        return $this->createApiRequest('ecgetbankbynum');
    }

    public function ecgetbanklist(): PendingRequest
    {
        return $this->createApiRequest('ecgetbanklist');
    }

    public function ecgetcity(): PendingRequest
    {
        return $this->createApiRequest('ecgetcity');
    }

    public function ecgetprovince(): PendingRequest
    {
        return $this->createApiRequest('ecgetprovince');
    }

    public function ecgetqrcode(): PendingRequest
    {
        return $this->createApiRequest('ecgetqrcode');
    }

    public function ecgetsubbranch(): PendingRequest
    {
        return $this->createApiRequest('ecgetsubbranch');
    }

    public function ewaybill_addsuborder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_addsuborder');
    }

    public function ewaybill_batchprintorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_batchprintorder');
    }

    public function ewaybill_cancelorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_cancelorder');
    }

    public function ewaybill_createorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_createorder');
    }

    public function ewaybill_createtemplate(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_createtemplate');
    }

    public function ewaybill_deltemplate(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_deltemplate');
    }

    public function ewaybill_getacct(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_getacct');
    }

    public function ewaybill_getdeliverylist(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_getdeliverylist');
    }

    public function ewaybill_getorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_getorder');
    }

    public function ewaybill_gettemplate(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_gettemplate');
    }

    public function ewaybill_gettemplatebyid(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_gettemplatebyid');
    }

    public function ewaybill_get_template_config(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_get_template_config');
    }

    public function ewaybill_precreateorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_precreateorder');
    }

    public function ewaybill_printorder(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_printorder');
    }

    public function ewaybill_updatetemplate(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_updatetemplate');
    }

    public function ewaybill_update_collection_info(): PendingRequest
    {
        return $this->createApiRequest('ewaybill_update_collection_info');
    }

    public function externalproductmapping(): PendingRequest
    {
        return $this->createApiRequest('externalproductmapping');
    }

    public function externalproductmappingnew(): PendingRequest
    {
        return $this->createApiRequest('externalproductmappingnew');
    }

    public function genaftersaleorder(): PendingRequest
    {
        return $this->createApiRequest('genaftersaleorder');
    }

    public function getAccessToken(): PendingRequest
    {
        return $this->createApiRequest('getAccessToken');
    }

    public function getaddress(): PendingRequest
    {
        return $this->createApiRequest('getaddress');
    }

    public function getaddresscode(): PendingRequest
    {
        return $this->createApiRequest('getaddresscode');
    }

    public function getaddresslist(): PendingRequest
    {
        return $this->createApiRequest('getaddresslist');
    }

    public function getaddressprioritysort(): PendingRequest
    {
        return $this->createApiRequest('getaddressprioritysort');
    }

    public function getaftersalelist(): PendingRequest
    {
        return $this->createApiRequest('getaftersalelist');
    }

    public function getaftersaleorder(): PendingRequest
    {
        return $this->createApiRequest('getaftersaleorder');
    }

    public function getaftersalereason(): PendingRequest
    {
        return $this->createApiRequest('getaftersalereason');
    }

    public function getaftersalerejectreason(): PendingRequest
    {
        return $this->createApiRequest('getaftersalerejectreason');
    }

    public function getallbrandslogic(): PendingRequest
    {
        return $this->createApiRequest('getallbrandslogic');
    }

    public function getallcategory(): PendingRequest
    {
        return $this->createApiRequest('getallcategory');
    }

    public function getApiDomainIp(): PendingRequest
    {
        return $this->createApiRequest('getApiDomainIp');
    }

    public function getApiQuota(): PendingRequest
    {
        return $this->createApiRequest('getApiQuota');
    }

    public function getbackground(): PendingRequest
    {
        return $this->createApiRequest('getbackground');
    }

    public function getbalance(): PendingRequest
    {
        return $this->createApiRequest('getbalance');
    }

    public function getbankacct(): PendingRequest
    {
        return $this->createApiRequest('getbankacct');
    }

    public function getbanner(): PendingRequest
    {
        return $this->createApiRequest('getbanner');
    }

    public function getbizcatflowdetail(): PendingRequest
    {
        return $this->createApiRequest('getbizcatflowdetail');
    }

    public function getbizcatflowlist(): PendingRequest
    {
        return $this->createApiRequest('getbizcatflowlist');
    }

    public function getbrandlistlogic(): PendingRequest
    {
        return $this->createApiRequest('getbrandlistlogic');
    }

    public function getbrandlogic(): PendingRequest
    {
        return $this->createApiRequest('getbrandlogic');
    }

    public function getCallbackIp(): PendingRequest
    {
        return $this->createApiRequest('getCallbackIp');
    }

    public function getcategorydetail(): PendingRequest
    {
        return $this->createApiRequest('getcategorydetail');
    }

    public function getcategoryproductrule(): PendingRequest
    {
        return $this->createApiRequest('getcategoryproductrule');
    }

    public function getcategoryrelationdetail(): PendingRequest
    {
        return $this->createApiRequest('getcategoryrelationdetail');
    }

    public function getcategoryrelationlist(): PendingRequest
    {
        return $this->createApiRequest('getcategoryrelationlist');
    }

    public function GetClassificationProductList(): PendingRequest
    {
        return $this->createApiRequest('GetClassificationProductList');
    }

    public function getclassificationtree(): PendingRequest
    {
        return $this->createApiRequest('getclassificationtree');
    }

    public function getcomplaintorder(): PendingRequest
    {
        return $this->createApiRequest('getcomplaintorder');
    }

    public function getcoupon(): PendingRequest
    {
        return $this->createApiRequest('getcoupon');
    }

    public function getcouponlist(): PendingRequest
    {
        return $this->createApiRequest('getcouponlist');
    }

    public function getdatabymediaid(): PendingRequest
    {
        return $this->createApiRequest('getdatabymediaid');
    }

    public function getdeliverycompanylistnew(): PendingRequest
    {
        return $this->createApiRequest('getdeliverycompanylistnew');
    }

    public function getdownloadurl(): PendingRequest
    {
        return $this->createApiRequest('getdownloadurl');
    }

    public function GetFavoritesCount(): PendingRequest
    {
        return $this->createApiRequest('GetFavoritesCount');
    }

    public function getfreighttemplatedetail(): PendingRequest
    {
        return $this->createApiRequest('getfreighttemplatedetail');
    }

    public function getfreighttemplatelist(): PendingRequest
    {
        return $this->createApiRequest('getfreighttemplatelist');
    }

    public function getfundsflowdetail(): PendingRequest
    {
        return $this->createApiRequest('getfundsflowdetail');
    }

    public function getfundsflowlist(): PendingRequest
    {
        return $this->createApiRequest('getfundsflowlist');
    }

    public function getgiftproduct(): PendingRequest
    {
        return $this->createApiRequest('getgiftproduct');
    }

    public function getgiftproductlist(): PendingRequest
    {
        return $this->createApiRequest('getgiftproductlist');
    }

    public function getguaranteeorder(): PendingRequest
    {
        return $this->createApiRequest('getguaranteeorder');
    }

    public function getinspectconfig(): PendingRequest
    {
        return $this->createApiRequest('getinspectconfig');
    }

    public function getinspectsubmitconfig(): PendingRequest
    {
        return $this->createApiRequest('getinspectsubmitconfig');
    }

    public function getitem(): PendingRequest
    {
        return $this->createApiRequest('getitem');
    }

    public function getitemlist(): PendingRequest
    {
        return $this->createApiRequest('getitemlist');
    }

    public function getlimiteddiscounttasklist(): PendingRequest
    {
        return $this->createApiRequest('getlimiteddiscounttasklist');
    }

    public function GetMchTicketDetail(): PendingRequest
    {
        return $this->createApiRequest('GetMchTicketDetail');
    }

    public function GetMchTicketList(): PendingRequest
    {
        return $this->createApiRequest('GetMchTicketList');
    }

    public function getorder(): PendingRequest
    {
        return $this->createApiRequest('getorder');
    }

    public function getorderlist(): PendingRequest
    {
        return $this->createApiRequest('getorderlist');
    }

    public function getpresentsuborder(): PendingRequest
    {
        return $this->createApiRequest('getpresentsuborder');
    }

    public function getpreshipmentchangeskuwaithandlelist(): PendingRequest
    {
        return $this->createApiRequest('getpreshipmentchangeskuwaithandlelist');
    }

    public function getproduct(): PendingRequest
    {
        return $this->createApiRequest('getproduct');
    }

    public function getproductauditquota(): PendingRequest
    {
        return $this->createApiRequest('getproductauditquota');
    }

    public function getproductauditstrategy(): PendingRequest
    {
        return $this->createApiRequest('getproductauditstrategy');
    }

    public function getproducth5url(): PendingRequest
    {
        return $this->createApiRequest('getproducth5url');
    }

    public function getproductlist(): PendingRequest
    {
        return $this->createApiRequest('getproductlist');
    }

    public function getproductqrcode(): PendingRequest
    {
        return $this->createApiRequest('getproductqrcode');
    }

    public function getproductrestrictedinfo(): PendingRequest
    {
        return $this->createApiRequest('getproductrestrictedinfo');
    }

    public function getproductscheme(): PendingRequest
    {
        return $this->createApiRequest('getproductscheme');
    }

    public function getproducttaglink(): PendingRequest
    {
        return $this->createApiRequest('getproducttaglink');
    }

    public function getpromoter(): PendingRequest
    {
        return $this->createApiRequest('getpromoter');
    }

    public function getpromoterlist(): PendingRequest
    {
        return $this->createApiRequest('getpromoterlist');
    }

    public function getrealnumberviewaudit(): PendingRequest
    {
        return $this->createApiRequest('getrealnumberviewaudit');
    }

    public function getRidInfo(): PendingRequest
    {
        return $this->createApiRequest('getRidInfo');
    }

    public function getserviceresult(): PendingRequest
    {
        return $this->createApiRequest('getserviceresult');
    }

    public function getshopfinderauthorizationlist(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderauthorizationlist');
    }

    public function getshopfinderlist(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderlist');
    }

    public function getshopfinderoverall(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderoverall');
    }

    public function getshopfinderproductlist(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderproductlist');
    }

    public function getshopfinderproductoverall(): PendingRequest
    {
        return $this->createApiRequest('getshopfinderproductoverall');
    }

    public function getshoph5url(): PendingRequest
    {
        return $this->createApiRequest('getshoph5url');
    }

    public function getshoplivelist(): PendingRequest
    {
        return $this->createApiRequest('getshoplivelist');
    }

    public function getshopoverall(): PendingRequest
    {
        return $this->createApiRequest('getshopoverall');
    }

    public function getshopproductdata(): PendingRequest
    {
        return $this->createApiRequest('getshopproductdata');
    }

    public function getshopproductlist(): PendingRequest
    {
        return $this->createApiRequest('getshopproductlist');
    }

    public function getshopqrcode(): PendingRequest
    {
        return $this->createApiRequest('getshopqrcode');
    }

    public function getshopsaleprofiledata(): PendingRequest
    {
        return $this->createApiRequest('getshopsaleprofiledata');
    }

    public function getshoptaglink(): PendingRequest
    {
        return $this->createApiRequest('getshoptaglink');
    }

    public function getStableAccessToken(): PendingRequest
    {
        return $this->createApiRequest('getStableAccessToken');
    }

    public function getstock(): PendingRequest
    {
        return $this->createApiRequest('getstock');
    }

    public function getstockflow(): PendingRequest
    {
        return $this->createApiRequest('getstockflow');
    }

    public function getstorewindowproductlist(): PendingRequest
    {
        return $this->createApiRequest('getstorewindowproductlist');
    }

    public function gettalentproductdata(): PendingRequest
    {
        return $this->createApiRequest('gettalentproductdata');
    }

    public function GetTicketClassConfig(): PendingRequest
    {
        return $this->createApiRequest('GetTicketClassConfig');
    }

    public function getusercoupon(): PendingRequest
    {
        return $this->createApiRequest('getusercoupon');
    }

    public function getusercouponlist(): PendingRequest
    {
        return $this->createApiRequest('getusercouponlist');
    }

    public function getuserinfo(): PendingRequest
    {
        return $this->createApiRequest('getuserinfo');
    }

    public function getuserlist(): PendingRequest
    {
        return $this->createApiRequest('getuserlist');
    }

    public function getuserscoreflowrecord(): PendingRequest
    {
        return $this->createApiRequest('getuserscoreflowrecord');
    }

    public function getvalidbrandlistlogic(): PendingRequest
    {
        return $this->createApiRequest('getvalidbrandlistlogic');
    }

    public function getvipuserscore(): PendingRequest
    {
        return $this->createApiRequest('getvipuserscore');
    }

    public function getwarehouse(): PendingRequest
    {
        return $this->createApiRequest('getwarehouse');
    }

    public function getwarehouselist(): PendingRequest
    {
        return $this->createApiRequest('getwarehouselist');
    }

    public function getwarehousestock(): PendingRequest
    {
        return $this->createApiRequest('getwarehousestock');
    }

    public function getwithdrawdetail(): PendingRequest
    {
        return $this->createApiRequest('getwithdrawdetail');
    }

    public function getwithdrawlist(): PendingRequest
    {
        return $this->createApiRequest('getwithdrawlist');
    }

    public function get_activity(): PendingRequest
    {
        return $this->createApiRequest('get_activity');
    }

    public function get_category_rule(): PendingRequest
    {
        return $this->createApiRequest('get_category_rule');
    }

    public function get_delivery_method_category_rule(): PendingRequest
    {
        return $this->createApiRequest('get_delivery_method_category_rule');
    }

    public function get_distribution(): PendingRequest
    {
        return $this->createApiRequest('get_distribution');
    }

    public function get_present(): PendingRequest
    {
        return $this->createApiRequest('get_present');
    }

    public function get_present_list(): PendingRequest
    {
        return $this->createApiRequest('get_present_list');
    }

    public function get_print_content_supplier(): PendingRequest
    {
        return $this->createApiRequest('get_print_content_supplier');
    }

    public function get_product_default_distribution(): PendingRequest
    {
        return $this->createApiRequest('get_product_default_distribution');
    }

    public function get_product_list(): PendingRequest
    {
        return $this->createApiRequest('get_product_list');
    }

    public function get_receiver_order_list(): PendingRequest
    {
        return $this->createApiRequest('get_receiver_order_list');
    }

    public function get_supplier_list(): PendingRequest
    {
        return $this->createApiRequest('get_supplier_list');
    }

    public function handlefastexchangereceipt(): PendingRequest
    {
        return $this->createApiRequest('handlefastexchangereceipt');
    }

    public function hidestorewindowproduct(): PendingRequest
    {
        return $this->createApiRequest('hidestorewindowproduct');
    }

    public function img_upload(): PendingRequest
    {
        return $this->createApiRequest('img_upload');
    }

    public function img_uploadv2(): PendingRequest
    {
        return $this->createApiRequest('img_uploadv2');
    }

    public function invite_supplier(): PendingRequest
    {
        return $this->createApiRequest('invite_supplier');
    }

    public function listingproduct(): PendingRequest
    {
        return $this->createApiRequest('listingproduct');
    }

    public function listorderflow(): PendingRequest
    {
        return $this->createApiRequest('listorderflow');
    }

    public function listspupromotionplans(): PendingRequest
    {
        return $this->createApiRequest('listspupromotionplans');
    }

    public function listspupromotiontalents(): PendingRequest
    {
        return $this->createApiRequest('listspupromotiontalents');
    }

    public function list_present_activity(): PendingRequest
    {
        return $this->createApiRequest('list_present_activity');
    }

    public function merchantacceptguarantee(): PendingRequest
    {
        return $this->createApiRequest('merchantacceptguarantee');
    }

    public function merchantmodifyguarantee(): PendingRequest
    {
        return $this->createApiRequest('merchantmodifyguarantee');
    }

    public function merchantproofguarantee(): PendingRequest
    {
        return $this->createApiRequest('merchantproofguarantee');
    }

    public function merchantrefuseguarantee(): PendingRequest
    {
        return $this->createApiRequest('merchantrefuseguarantee');
    }

    public function merchantreship(): PendingRequest
    {
        return $this->createApiRequest('merchantreship');
    }

    public function merchantupdateaftersale(): PendingRequest
    {
        return $this->createApiRequest('merchantupdateaftersale');
    }

    public function merchantupdatereshipexpress(): PendingRequest
    {
        return $this->createApiRequest('merchantupdatereshipexpress');
    }

    public function mmecapi_basicinfo(): PendingRequest
    {
        return $this->createApiRequest('mmecapi_basicinfo');
    }

    public function mmecapi_getaftersalereasonbyorder(): PendingRequest
    {
        return $this->createApiRequest('mmecapi_getaftersalereasonbyorder');
    }

    public function mmecapi_getexchangeableskulist(): PendingRequest
    {
        return $this->createApiRequest('mmecapi_getexchangeableskulist');
    }

    public function mmecapi_syncworkorder(): PendingRequest
    {
        return $this->createApiRequest('mmecapi_syncworkorder');
    }

    public function OperateMchTicket(): PendingRequest
    {
        return $this->createApiRequest('OperateMchTicket');
    }

    public function presentnote(): PendingRequest
    {
        return $this->createApiRequest('presentnote');
    }

    public function printinspectcode(): PendingRequest
    {
        return $this->createApiRequest('printinspectcode');
    }

    public function privatenumberaddphone(): PendingRequest
    {
        return $this->createApiRequest('privatenumberaddphone');
    }

    public function PrivateNumberGetShopPhone(): PendingRequest
    {
        return $this->createApiRequest('PrivateNumberGetShopPhone');
    }

    public function privatenumbersendverifycode(): PendingRequest
    {
        return $this->createApiRequest('privatenumbersendverifycode');
    }

    public function productbrandrecommend(): PendingRequest
    {
        return $this->createApiRequest('productbrandrecommend');
    }

    public function product_classify(): PendingRequest
    {
        return $this->createApiRequest('product_classify');
    }

    public function pullshopuserbookinglist(): PendingRequest
    {
        return $this->createApiRequest('pullshopuserbookinglist');
    }

    public function qualificationupload(): PendingRequest
    {
        return $this->createApiRequest('qualificationupload');
    }

    public function querydeliverynegotiation(): PendingRequest
    {
        return $this->createApiRequest('querydeliverynegotiation');
    }

    public function query_invoicing_info(): PendingRequest
    {
        return $this->createApiRequest('query_invoicing_info');
    }

    public function refundpricediff(): PendingRequest
    {
        return $this->createApiRequest('refundpricediff');
    }

    public function registerlogistics(): PendingRequest
    {
        return $this->createApiRequest('registerlogistics');
    }

    public function rejectapply(): PendingRequest
    {
        return $this->createApiRequest('rejectapply');
    }

    public function rejectexchangereship(): PendingRequest
    {
        return $this->createApiRequest('rejectexchangereship');
    }

    public function rejectorderaddressmodifyapply(): PendingRequest
    {
        return $this->createApiRequest('rejectorderaddressmodifyapply');
    }

    public function rejectpreshipmentchangesku(): PendingRequest
    {
        return $this->createApiRequest('rejectpreshipmentchangesku');
    }

    public function removebackground(): PendingRequest
    {
        return $this->createApiRequest('removebackground');
    }

    public function removebanner(): PendingRequest
    {
        return $this->createApiRequest('removebanner');
    }

    public function reorderstorewindowproduct(): PendingRequest
    {
        return $this->createApiRequest('reorderstorewindowproduct');
    }

    public function searchguaranteeorder(): PendingRequest
    {
        return $this->createApiRequest('searchguaranteeorder');
    }

    public function searchorder(): PendingRequest
    {
        return $this->createApiRequest('searchorder');
    }

    public function senddelivery(): PendingRequest
    {
        return $this->createApiRequest('senddelivery');
    }

    public function sendmsg(): PendingRequest
    {
        return $this->createApiRequest('sendmsg');
    }

    public function setaddressprioritysort(): PendingRequest
    {
        return $this->createApiRequest('setaddressprioritysort');
    }

    public function setbankacct(): PendingRequest
    {
        return $this->createApiRequest('setbankacct');
    }

    public function setblindboxitem(): PendingRequest
    {
        return $this->createApiRequest('setblindboxitem');
    }

    public function setproductasgift(): PendingRequest
    {
        return $this->createApiRequest('setproductasgift');
    }

    public function setproductauditstrategy(): PendingRequest
    {
        return $this->createApiRequest('setproductauditstrategy');
    }

    public function settopstorewindowproduct(): PendingRequest
    {
        return $this->createApiRequest('settopstorewindowproduct');
    }

    public function set_all_distribution(): PendingRequest
    {
        return $this->createApiRequest('set_all_distribution');
    }

    public function set_manually_distribution(): PendingRequest
    {
        return $this->createApiRequest('set_manually_distribution');
    }

    public function set_present_receiver(): PendingRequest
    {
        return $this->createApiRequest('set_present_receiver');
    }

    public function set_present_wishmessage(): PendingRequest
    {
        return $this->createApiRequest('set_present_wishmessage');
    }

    public function set_product_distribution(): PendingRequest
    {
        return $this->createApiRequest('set_product_distribution');
    }

    public function shop_get_wecom_openid(): PendingRequest
    {
        return $this->createApiRequest('shop_get_wecom_openid');
    }

    public function stopgiftactivity(): PendingRequest
    {
        return $this->createApiRequest('stopgiftactivity');
    }

    public function stoplimiteddiscounttask(): PendingRequest
    {
        return $this->createApiRequest('stoplimiteddiscounttask');
    }

    public function submitbackgroundapply(): PendingRequest
    {
        return $this->createApiRequest('submitbackgroundapply');
    }

    public function submitbannerapply(): PendingRequest
    {
        return $this->createApiRequest('submitbannerapply');
    }

    public function submitdeliverynegotiation(): PendingRequest
    {
        return $this->createApiRequest('submitdeliverynegotiation');
    }

    public function submitfreshinspectinfo(): PendingRequest
    {
        return $this->createApiRequest('submitfreshinspectinfo');
    }

    public function submitinspectinfo(): PendingRequest
    {
        return $this->createApiRequest('submitinspectinfo');
    }

    public function submitwithdraw(): PendingRequest
    {
        return $this->createApiRequest('submitwithdraw');
    }

    public function supplyorder_get(): PendingRequest
    {
        return $this->createApiRequest('supplyorder_get');
    }

    public function supplyorder_list(): PendingRequest
    {
        return $this->createApiRequest('supplyorder_list');
    }

    public function supplyorder_search(): PendingRequest
    {
        return $this->createApiRequest('supplyorder_search');
    }

    public function updateaddress(): PendingRequest
    {
        return $this->createApiRequest('updateaddress');
    }

    public function updatebrandlogic(): PendingRequest
    {
        return $this->createApiRequest('updatebrandlogic');
    }

    public function updatecoupon(): PendingRequest
    {
        return $this->createApiRequest('updatecoupon');
    }

    public function updatecouponstatus(): PendingRequest
    {
        return $this->createApiRequest('updatecouponstatus');
    }

    public function updatefreighttemplate(): PendingRequest
    {
        return $this->createApiRequest('updatefreighttemplate');
    }

    public function updategiftproduct(): PendingRequest
    {
        return $this->createApiRequest('updategiftproduct');
    }

    public function updategiftstock(): PendingRequest
    {
        return $this->createApiRequest('updategiftstock');
    }

    public function updatelimiteddiscounttask(): PendingRequest
    {
        return $this->createApiRequest('updatelimiteddiscounttask');
    }

    public function updateproduct(): PendingRequest
    {
        return $this->createApiRequest('updateproduct');
    }

    public function updateproductauditfree(): PendingRequest
    {
        return $this->createApiRequest('updateproductauditfree');
    }

    public function updatestock(): PendingRequest
    {
        return $this->createApiRequest('updatestock');
    }

    public function updatetalent(): PendingRequest
    {
        return $this->createApiRequest('updatetalent');
    }

    public function updatewarehousedetail(): PendingRequest
    {
        return $this->createApiRequest('updatewarehousedetail');
    }

    public function updatewarehousestock(): PendingRequest
    {
        return $this->createApiRequest('updatewarehousestock');
    }

    public function upditem(): PendingRequest
    {
        return $this->createApiRequest('upditem');
    }

    public function uploadec(): PendingRequest
    {
        return $this->createApiRequest('uploadec');
    }

    public function uploadrefundcertificate(): PendingRequest
    {
        return $this->createApiRequest('uploadrefundcertificate');
    }

    public function upload_invoice_file(): PendingRequest
    {
        return $this->createApiRequest('upload_invoice_file');
    }

    public function upload_invoice_info(): PendingRequest
    {
        return $this->createApiRequest('upload_invoice_info');
    }

    public function v3_getwxainfo(): PendingRequest
    {
        return $this->createApiRequest('v3_getwxainfo');
    }

    public function v3_wxa_adduserinfo(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_adduserinfo');
    }

    public function v3_wxa_deluserinfo(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_deluserinfo');
    }

    public function v3_wxa_getshoplist(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_getshoplist');
    }

    public function v3_wxa_getuserinfo(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_getuserinfo');
    }

    public function v3_wxa_getuserlist(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_getuserlist');
    }

    public function v3_wxa_updateuserinfo(): PendingRequest
    {
        return $this->createApiRequest('v3_wxa_updateuserinfo');
    }

    public function video_finishupload(): PendingRequest
    {
        return $this->createApiRequest('video_finishupload');
    }

    public function video_getplayinfo(): PendingRequest
    {
        return $this->createApiRequest('video_getplayinfo');
    }

    public function video_initupload(): PendingRequest
    {
        return $this->createApiRequest('video_initupload');
    }

    public function video_uploadpart(): PendingRequest
    {
        return $this->createApiRequest('video_uploadpart');
    }

    abstract protected function createApiRequest(string $apiName): PendingRequest;
}
