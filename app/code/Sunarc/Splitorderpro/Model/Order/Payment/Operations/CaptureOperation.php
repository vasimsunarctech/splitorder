<?php
namespace Sunarc\Splitorderpro\Model\Order\Payment\Operations;

use Magento\Sales\Api\Data\InvoiceInterface;
use Magento\Sales\Api\Data\OrderPaymentInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Payment;
use Magento\Framework\Event\ManagerInterface as EventManagerInterface;
use Magento\Sales\Model\Order\Payment\State\CommandInterface;
use Magento\Sales\Model\Order\Payment\Transaction\BuilderInterface;
use Magento\Sales\Model\Order\Payment\Transaction\ManagerInterface;
use Magento\Sales\Model\Order\Payment\Operations\CaptureOperation
        as MainCaptureOperation;

/**
 * @author    Sunarc Team <support@sunarctechnologies.com>
 * @copyright 2021  Sunarc Technologies Pvt. Ltd.
 * @license   Open Software License (OSL 3.0)
 * @link      https://www.suncartstore.com/
 */
class CaptureOperation extends MainCaptureOperation
{
    /**
     * Captures payment.
     *
     * @param OrderPaymentInterface $payment Order Payment
     * @param InvoiceInterface|null $invoice Invoice
     *
     * @return OrderPaymentInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function capture(OrderPaymentInterface $payment, $invoice)
    {
        //
    }
}
