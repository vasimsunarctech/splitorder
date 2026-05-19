<?php
namespace Sunarc\Splitorderpro\Observer;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;

class SalesOrderInvoicePay implements ObserverInterface
{
/**
* @param EventObserver $observer
* @return $this
*/
public function execute(EventObserver $observer)
{
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $invoiceRepository = $objectManager->get('\Magento\Sales\Api\InvoiceRepositoryInterface');
        $registry = $objectManager->get('\Magento\Framework\Registry');


        $invoice = $observer->getEvent()->getInvoice();
        $order = $invoice->getOrder();

   
     /* reset total_paid & base_total_paid of order */
    // $order->setTotalPaid($order->getTotalPaid() - $invoice->getGrandTotal());
    // $order->setBaseTotalPaid($order->getBaseTotalPaid() - $invoice->getBaseGrandTotal());

    $invoice->setGrandTotal($order->getGrandTotal());

    //  $order->setTotalPaid(0)
    //     ->setBaseTotalPaid(0)
    //     ->setBaseTotalInvoiced(0)
    //     ->setTotalInvoiced(0)
    //     ->setBaseSubtotalInvoiced(0)
    //     ->setSubtotalInvoiced(0)
    //     ->setBaseShippingInvoiced(0)
    //     ->setShippingInvoiced(0)
    //     ->setBaseDiscountInvoiced(0)
    //     ->setDiscountInvoiced(0);
}
}