<?php

namespace Sunarc\Splitorderpro\Plugin;

class CustomOrderIds
{
    protected $orderFactory;
    protected $registry;
    protected $productMetadata;

    public function __construct(
        \Magento\Sales\Model\OrderFactory $orderFactory,
        \Magento\Framework\Registry $registry,
        \Magento\Framework\App\ProductMetadataInterface $productMetadata
    ) {
        $this->orderFactory = $orderFactory;
        $this->registry = $registry;
        $this->productMetadata = $productMetadata;
    }

    public function afterSavePaymentInformationAndPlaceOrder(
        \Magento\Checkout\Api\PaymentInformationManagementInterface $subject,
        $result,
        $cartId,
        \Magento\Quote\Api\Data\PaymentInterface $paymentMethod,
        ?\Magento\Quote\Api\Data\AddressInterface $billingAddress = null
    ) {
        
        $version = $this->productMetadata->getVersion();
        if (version_compare($version, '2.4.6', '>=')) {
            
            $originalOrderId = $result;
    
            $customOrderId = $this->generateCustomOrderId();
    
            // Save the custom order ID to the order
            // $order = $this->orderFactory->create()->loadByIncrementId($originalOrderId);
            // $order->setCustomOrderId($customOrderId);
            // $order->save();
    
            // Return the custom order ID instead of the original order ID
            return $customOrderId;
        }

        return $result;

    }

    protected function generateCustomOrderId()
    {
        $orderIds = $this->registry->registry('api_orderId');
        return $orderIds;

    }
}
