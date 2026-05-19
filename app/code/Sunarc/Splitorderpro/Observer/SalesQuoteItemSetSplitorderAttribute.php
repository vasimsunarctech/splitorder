<?php
namespace Sunarc\Splitorderpro\Observer;

use Magento\Framework\Event\ObserverInterface;

use Magento\Catalog\Model\Product;

class salesQuoteItemSetSplitorderAttribute implements ObserverInterface
{
    protected $eavConfig;
    protected $_productloader;
    protected $helperData;
    protected $product;
    protected $quote;

    public function __construct(
        \Magento\Catalog\Model\Product $product,
        \Magento\Eav\Model\Config $eavConfig,
        \Magento\Quote\Model\Quote\Item $quote,
        \Magento\Catalog\Model\ProductFactory $_productloader,
        \Sunarc\Splitorderpro\Helper\Data $helperData
    ) {
        $this->product = $product;
        $this->eavConfig = $eavConfig;
        $this->quote = $quote;
        $this->_productloader = $_productloader;
        $this->helperData = $helperData;
    }
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $product = $observer->getProduct();
        $quoteItem = $observer->getQuoteItem();
        $optionsValue=[];
        $splitAttributeId='';
        $splitAttributeId=$this->helperData->getSplitAttrId();
        if ($splitAttributeId !='') {
          //get attribute code by which order will split
            $splitAttributeCode =$this->helperData->getSplitAttrCode($splitAttributeId);
          //get productIds on the basis of attribute options
            list($splitAttribute,$attrOptionArray) = $this->helperData->getsplitorderCollection();
            foreach ($attrOptionArray as $optionId) {
                $optionsValue[] = $optionId;
            }
            $_product = $this->_productloader->create()->load($product->getId());

            $attr = $_product->getResource()->getAttribute($splitAttributeCode);
            $splitAttributeValue = $_product->getData($splitAttributeCode);
        //$optText = $attr->getSource()->getOptionText($splitAttributeValue);

          
            if ($splitAttributeValue != '' && in_array($splitAttributeValue, $optionsValue)) {
                 $quoteItem->setSplitAttributeValue($splitAttributeValue);
                 $quoteItem->setSplitAttributeCode($splitAttributeCode);
            } 
            // else {

            //     //if (!in_array($quoteItem->getProductType(), array('virtual', 'downloadable'))) {
            //         $quoteItem->setSplitAttributeValue('remaining');
            //         $quoteItem->setSplitAttributeCode($splitAttributeCode);
            //    // }

            // }
        }
    }
}
