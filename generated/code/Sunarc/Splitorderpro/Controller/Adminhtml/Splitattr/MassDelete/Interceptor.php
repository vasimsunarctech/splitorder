<?php
namespace Sunarc\Splitorderpro\Controller\Adminhtml\Splitattr\MassDelete;

/**
 * Interceptor class for @see \Sunarc\Splitorderpro\Controller\Adminhtml\Splitattr\MassDelete
 */
class Interceptor extends \Sunarc\Splitorderpro\Controller\Adminhtml\Splitattr\MassDelete implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Sunarc\Splitorderpro\Api\SplitattrRepositoryInterface $splitattrRepository, \Magento\Ui\Component\MassAction\Filter $filter, \Sunarc\Splitorderpro\Model\ResourceModel\Splitattr\CollectionFactory $collectionFactory, $successMessage, $errorMessage)
    {
        $this->___init();
        parent::__construct($context, $splitattrRepository, $filter, $collectionFactory, $successMessage, $errorMessage);
    }

    /**
     * {@inheritdoc}
     */
    public function execute()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'execute');
        return $pluginInfo ? $this->___callPlugins('execute', func_get_args(), $pluginInfo) : parent::execute();
    }

    /**
     * {@inheritdoc}
     */
    public function dispatch(\Magento\Framework\App\RequestInterface $request)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'dispatch');
        return $pluginInfo ? $this->___callPlugins('dispatch', func_get_args(), $pluginInfo) : parent::dispatch($request);
    }
}
