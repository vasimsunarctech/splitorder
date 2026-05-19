<?php
/**
 * Sunarc_Splitorderpro
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@magentocommerce.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade Magento to newer
 * versions in the future. If you wish to customize Magento for your
 * needs please refer to http://www.magentocommerce.com for more information.
 *
 * Sunarc_Splitorderpro
 *
 * @category Sunarc_Splitorderpro
 * @package Sunarc_Splitorderpro
 * @copyright Copyright (c) Sunarc Technologies (https://www.sunarctechnologies.com)
 * @license http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @author Sunarc_Splitorderpro Team support@sunarctechnologies.com
 *
 */

namespace Sunarc\Splitorderpro\Helper;

use \Magento\Framework\App\Helper\AbstractHelper;
use \Sunarc\Splitorderpro\Model\ResourceModel\Splitattr\CollectionFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Sales\Model\ResourceModel\Order\Invoice\CollectionFactory as InvoiceCollectionFactory;
use Magento\Sales\Model\Service\InvoiceService;
use Magento\Framework\DB\TransactionFactory;
use Magento\Sales\Model\Order\Invoice;
use Magento\Sales\Api\InvoiceItemRepositoryInterface;
use Magento\Framework\Registry;

class Data extends AbstractHelper
{

    const CONFIG_PATH_MODULE_ENABLED = 'splitorderpro/general/enable';
    const CONFIG_PATH_CONDITION_ENABLED = 'splitorderpro/general/selectoption';
    const CONFIG_PATH_CONDITION_PRICE = 'splitorderpro/general/selectprice';


    protected $scopeConfig;
    protected $eavConfig;
    protected $block;
    protected $splitattrCollectionFactory;
    protected $checkoutSession;
    protected $authSession;
    protected $orderCollectionFactory;
    protected $userFactory;
    protected $_productloader;
    protected $_catalogProductTypeConfigurable;
    protected $attributeFactory;
    protected $emailNotification;

    protected $invoiceCollectionFactory;
    protected $invoiceService;
    protected $transactionFactory;
    protected $invoiceItem;
    protected $_objectManager;
    protected $orderRepository;
    protected $orderFactory;

    protected $_orderRepository;
    protected $searchCriteriaBuilder;
    protected $invoiceRepository;
    protected $_transaction;
    protected $registry;

    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Eav\Model\Config $eavConfig,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Backend\Model\Auth\Session $authSession,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory,
        \Magento\User\Model\UserFactory $userFactory,
        CollectionFactory $splitattrCollectionFactory,
        \Magento\Catalog\Model\ProductFactory $_productloader,
        \Magento\ConfigurableProduct\Model\ResourceModel\Product\Type\Configurable $catalogProductTypeConfigurable,
        \Magento\Catalog\Model\ResourceModel\Eav\AttributeFactory $attributeFactory,
        \Sunarc\Splitorderpro\Model\EmailNotification $emailNotification,
        InvoiceCollectionFactory $invoiceCollectionFactory,
        InvoiceService $invoiceService,
        TransactionFactory $transactionFactory,
        InvoiceItemRepositoryInterface $invoiceItem,
        \Magento\Framework\ObjectManagerInterface $objectmanager,
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository,
        \Magento\Sales\Model\OrderFactory $orderFactory,
        \Magento\Framework\DB\Transaction $transaction,
        \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder,
        \Magento\Sales\Api\InvoiceRepositoryInterface $invoiceRepository,
        Registry $registry

    ) {
    
        $this->scopeConfig = $scopeConfig;
        $this->checkoutSession = $checkoutSession;
        $this->eavConfig = $eavConfig;
        $this->authSession = $authSession;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->userFactory = $userFactory;
        $this->splitattrCollectionFactory = $splitattrCollectionFactory;
        $this->_productloader = $_productloader;
        $this->_catalogProductTypeConfigurable = $catalogProductTypeConfigurable;
        $this->attributeFactory = $attributeFactory;
        $this->emailNotification = $emailNotification;
        $this->_objectManager = $objectmanager;

        $this->invoiceCollectionFactory = $invoiceCollectionFactory;
        $this->invoiceService = $invoiceService;
        $this->transactionFactory = $transactionFactory;

        $this->invoiceItem = $invoiceItem;
        $this->orderRepository = $orderRepository;
        $this->orderFactory = $orderFactory;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->invoiceRepository = $invoiceRepository;
        $this->registry = $registry;

    }

    /*
     * check if module enabled
     */
    public function getConfigModuleEnabled()
    {
        return $this->scopeConfig->getValue(self::CONFIG_PATH_MODULE_ENABLED, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    /*
     * check min price
     */
    public function getConfigPrice()
    {
        return $this->scopeConfig->getValue(self::CONFIG_PATH_CONDITION_PRICE, \Magento\Store\Model\ScopeInterface::SCOPE_STORES);
    }

    /*
     * check enabled conditions
     */
    public function getConditionEnabled()
    {
        return $this->scopeConfig->getValue(self::CONFIG_PATH_CONDITION_ENABLED, \Magento\Store\Model\ScopeInterface::SCOPE_STORE);
    }

    /**
     * used if order splits on the basis of 'split order if attribute exists'
     * Check the attribute exist in order or not.
     * @access public
     *
     */

    public function checkAttributeExist()
    {
        if ($this->getsplitorderproCollection()!=0) {
            list($splitAttribute, $attrOptionArray) = $this->getsplitorderproCollection();
            $attributeData = [];
            $attributeExist = 0;
            $splitAttributeCode = $attributeCode = $this->getSplitAttrCode($splitAttribute);
            foreach ($this->checkoutSession->getQuote()->getAllItems() as $item) {
                $product = $this->_productloader->create()->load($item->getProduct()->getId());
                $optText = $product->getAttributeText($splitAttributeCode);
                if (is_array($optText) && $optText) {
                    foreach ($optText as $value) {
                        $attr = $product->getResource()->getAttribute($splitAttributeCode);
                        $attributeData[] = $attr->getSource()->getOptionId($value);
                    }
                } else {
                    $attr = $product->getResource()->getAttribute($splitAttributeCode);
                    $attributeData[] = $attr->getSource()->getOptionId($optText);
                }
            }

            $count = count(array_intersect($attrOptionArray, $attributeData));
            if ($count) {
                $attributeExist = 1;
            }
            return $attributeExist;
        } else {
            return 0;
        }
    }

    /**
     * used if order splits on the basis of 'split order on basis of attribute'
     * Return Product Ids on the basis of their attributes
     * Check the attribute exist in order or not.
     * @access public
     * @return array
     */
    public function splitAttribute()
    {
        $optionText=[];
        $productIDs=[];
        if ($this->getsplitorderproCollection()!=0) {
            list($splitAttribute, $attrOptionArray) = $this->getsplitorderproCollection();
            $attributeCode = $this->getSplitAttrCode($splitAttribute);
            foreach ($this->checkoutSession->getQuote()->getAllItems() as $item) {
                //get productId's array getting option value from each product
                $product = $this->_productloader->create()->load($item->getProduct()->getId());
                if ($product->getTypeId() == 'virtual') {
                    $product_new = $this->_catalogProductTypeConfigurable->getParentIdsByChild($item->getProduct()->getId());
                    $optText = $product->getAttributeText($attributeCode);
                    if (is_array($optText) && $optText) {
                        $check_arr_i = 0;
                        foreach ($optText as $value) {
                            if ($check_arr_i == 0) {
                                $productIDs[$value][] = $product_new[0];
                                $check_arr_i = 1;
                            }
                        }
                    } else {
                        $productIDs[$product->getAttributeText($attributeCode)][] = $product_new[0];
                    }
                } elseif ($product->getTypeId() != 'configurable') {
                    $optText = $product->getAttributeText($attributeCode);
                    if (is_array($optText) && $optText) {
                        $check_arr_i = 0;
                        foreach ($optText as $value) {
                            if ($check_arr_i == 0) {
                                $productIDs[$value][] = $item->getProduct()->getId();
                                $check_arr_i = 1;
                            }
                        }
                    } else {
                        $productIDs[$product->getAttributeText($attributeCode)][] = $item->getProduct()->getId();
                    }
                }
            }


            return $productIDs;
        } else {
            $new_array= [];
            return $new_array;
        }
    }
    /**
     * used if order splits on the basis of 'split order on basis of attribute'
     * Return Attribute Ids of selected attribute from split order by attribute grid
     * @access public
     * @return array
     */
    public function getSplitAttrId()
    {
        //get attribute ids by which order will split
        list($splitAttribute,$attrOptionArray) = $this->getsplitorderproCollection();
        return $splitAttribute;
    }
    /**
     * used if order splits on the basis of 'split order on basis of attribute'
     * Return split order attribute options array based on selected attribute from split order by attribute grid
     * @access public
     * @return array
     */
    public function splitoptionArr()
    {
        list($splitAttribute,$attrOptionArray) = $this->getsplitorderproCollection();
        $attributeCode = $this->getSplitAttrCode($splitAttribute);
        $entityType = 'catalog_product';
        //get attribute details from attribute code
        $attributeDetails = $this->eavConfig->getAttribute("catalog_product", $attributeCode);
        foreach ($attrOptionArray as $optionId) {
            //get attribute option's label from option id
            $optionText[] = $attributeDetails->getSource()->getOptionText($optionId);
        }

        return $optionText;
    }

    public function getsplitorderproCollection()
    {
        $splitFactory = $this->splitattrCollectionFactory->create()->addFieldToSelect('split_order_attr')
            ->addFieldToSelect('attr_value')
            ->setOrder('priority', 'ASC')
            ->setOrder('updated_at', 'DESC')
            ->getFirstItem();

        $storeData=$splitFactory->getData();
        if (!empty($storeData)) {
            $latestSplitAttr = $splitFactory->getFirstItem();
            $attributeOptions = $storeData['attr_value'];

            $attrOptionArray = explode(',', $attributeOptions);
            $splitAttribute = $storeData['split_order_attr'];
            return [$splitAttribute, $attrOptionArray];
        } else {
            return '';
        }
    }

    /**
     * @param $splitAttribute
     * @return mixed
     */
    public function getSplitAttrCode($splitAttribute)
    {
        $eavModel  = $this->attributeFactory->create();
        $attr = $eavModel->load($splitAttribute);
        $attributeCode = $eavModel->getAttributeCode();
        return $attributeCode;
    }
    public function setOrderEmail($order)
    {
        $this->emailNotification->setNewOrder($order);
    }
    public function getsplitorderCollection()
    {
        $storeData = [];
        $splitFactory = $this->splitattrCollectionFactory->create()->addFieldToSelect('split_order_attr')
            ->addFieldToSelect('attr_value')
            ->setOrder('priority', 'ASC')
            ->setOrder('updated_at', 'DESC')
            ->getFirstItem();
        $storeData = $splitFactory->getData();
        if (!(empty($storeData))) {
            $latestSplitAttr = $splitFactory->getFirstItem();
            $attributeOptions = $storeData['attr_value'];
            $attrOptionArray = explode(',', $attributeOptions);
            $splitAttribute = $storeData['split_order_attr'];
            return [$splitAttribute, $attrOptionArray];
        } else {
            return null;
        }
    }

    // public function createInvoice($orderId)
    // {
    //     $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/extension.log');
    //     $logger = new \Zend_Log();
    //     $logger->addWriter($writer);
    //     $logger->info('createInvoice');
    //     $logger->info('orderId '.$orderId);

    //     try {
    //         $order = $this->orderRepository->get($orderId);
    //         $logger->info('order '.json_encode($order->canInvoice()));
    //         if($order->canInvoice()) {
    //             $logger->info('IN IF canInvoice ');
    //             // $logger->info('InvOrderId '.$orderId);
    //             $invoice = $this->invoiceService->prepareInvoice($order);
    //             $invoice->register();
    //             $invoice->save();
    //             $transactionSave = $this->transactionFactory->create()->addObject(
    //                 $invoice
    //             )->addObject(
    //                 $invoice->getOrder()
    //             );
    //             $transactionSave->save();
    //         }
    //     } catch (\Exception $e) {
    //         $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
    //         $objectManager->get('Psr\Log\LoggerInterface')->info("auto_invoice_error", ['auto_invoice_error', $e->getMessage()]);
    //         $objectManager->get('Psr\Log\LoggerInterface')->info("auto_invoice_error", ['order_id', $orderdetails->getIncrementId()]);
    //     }

    //     // return true;
    // }

    public function createInvoice($orderId, $mainorder='')
    {
        
        $order = $this->orderFactory->create()->load($orderId);
        $invoiceCollection = $order->getInvoiceCollection();
        if($this->registry->registry('isSecureArea')){
            $this->registry->unregister('isSecureArea');
        }
        $this->registry->register('isSecureArea', true);

        foreach($invoiceCollection as $in){

            $this->invoiceRepository->delete($in);
        }

        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $orderConverter = $objectManager->get('\Magento\Sales\Model\Convert\Order');

        try {
            $order = $this->orderRepository->get($orderId);

          //  if($order->canInvoice()) {
                $invoice = $this->invoiceService->prepareInvoice($order);
                $shippingAmount = $order->getShippingAmount();
                // $invoice->setStatus('paid');
                $invoice->setShippingAmount($shippingAmount);
                $invoice->setBaseShippingAmount($shippingAmount);
                $invoice->setDiscountAmount($order->getDiscountAmount());
                $invoice->setBaseDiscountAmount($order->getBaseDiscountAmount());
                $invoice->setSubtotal($order->getSubtotal()); // wrong
                $invoice->setSubtotalIncTax($order->getSubtotalInclTax());
                $invoice->setBaseSubtotalIncTax($order->getBaseSubtotalInclTax());
                $invoice->setTaxAmount($order->getTaxAmount()); 
                $invoice->setBaseTaxAmount($order->getBaseTaxInvoiced()); 
                $invoice->setBaseTaxAmount($order->getBaseTaxAmount());
                
                // Recalculate totals
                $invoice->setGrandTotal($order->getSubtotal() + $shippingAmount + $order->getTaxAmount() - $order->getDiscountAmount());
                $invoice->setBaseGrandTotal($order->getSubtotalInclTax() + $shippingAmount + $order->getTaxAmount() - $order->getDiscountAmount());

                $order = $invoice->getOrder();
                // $order->setTotalPaid($invoice->getGrandTotal())
                //     ->setBaseTotalPaid($invoice->getBaseGrandTotal());
                $invoice->register();



                foreach($order->getAllItems() as $orderItem){
                    if($order->getPayment()->getData('additional_information')['paypal_payment_status'] == 'completed'){
                        $invoiceItem = $orderConverter->itemToInvoiceItem($orderItem);
                        $invoice->addItem($invoiceItem);
                    }     
                       
                }
                $invoice->save();
                $transactionSave = $this->transactionFactory->create()->addObject(
                    $invoice
                )->addObject(
                    $invoice->getOrder()
                );
                $transactionSave->save();


                $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
                $order = $objectManager->create('\Magento\Sales\Model\OrderRepository')->get($orderId);
                
                $_invoiceItemCollectionFactory = $objectManager->get('\Magento\Sales\Model\ResourceModel\Order\Invoice\Item\CollectionFactory');
                $invoiceData = $order->getInvoiceCollection();
                foreach($invoiceData as $data){
                    $entityId = $data->getEntityId();
                }
                
                $collection = $_invoiceItemCollectionFactory->create()->setInvoiceFilter($entityId);
                foreach ($collection as $item) {
                    foreach($order->getAllItems() as $orderItem){
                        if($orderItem->getProductType() == 'bundle'){
                            $item->setQty($orderItem->getQtyOrdered());
                                $item->setBaseRowTotal($orderItem->getBaseRowTotal());
                                $item->setRowTotal($orderItem->getRowTotal());
                                $item->setBaseTaxAmount($orderItem->getBaseTaxAmount());
                                $item->setTaxAmount($orderItem->getTaxAmount());
                                $item->setDiscountAmount($orderItem->getDiscountAmount());
                                $item->setBaseDiscountAmount($orderItem->getBaseDiscountAmount());
                                $item->setBaseRowTotalInclTax($orderItem->getRowTotalInclTax());
                                $item->setRowTotalInclTax($orderItem->getBaseRowTotalInclTax());
                                $item->save();
                        }
                        else{
                            if($item['order_item_id'] == $orderItem['item_id']){
                                $item->setQty($orderItem->getQtyOrdered());
                                $item->setBaseRowTotal($orderItem->getBaseRowTotal());
                                $item->setRowTotal($orderItem->getRowTotal());
                                $item->setBaseTaxAmount($orderItem->getBaseTaxAmount());
                                $item->setTaxAmount($orderItem->getTaxAmount());
                                $item->setDiscountAmount($orderItem->getDiscountAmount());
                                $item->setBaseDiscountAmount($orderItem->getBaseDiscountAmount());
                                $item->setBaseRowTotalInclTax($orderItem->getRowTotalInclTax());
                                $item->setRowTotalInclTax($orderItem->getBaseRowTotalInclTax());
                                $item->save();
    
                            }

                        }
                    }
                }



           // }
        } catch (\Exception $e) {
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
            $objectManager->get('Psr\Log\LoggerInterface')->info("auto_invoice_error", ['auto_invoice_error', $e->getMessage()]);
            // $objectManager->get('Psr\Log\LoggerInterface')->info("auto_invoice_error", ['order_id', $orderdetails->getIncrementId()]);
        }
    }
    
}