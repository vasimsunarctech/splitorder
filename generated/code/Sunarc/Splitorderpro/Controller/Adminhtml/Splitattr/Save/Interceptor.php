<?php
namespace Sunarc\Splitorderpro\Controller\Adminhtml\Splitattr\Save;

/**
 * Interceptor class for @see \Sunarc\Splitorderpro\Controller\Adminhtml\Splitattr\Save
 */
class Interceptor extends \Sunarc\Splitorderpro\Controller\Adminhtml\Splitattr\Save implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Magento\Framework\Registry $coreRegistry, \Sunarc\Splitorderpro\Api\SplitattrRepositoryInterface $splitattrRepository, \Magento\Framework\View\Result\PageFactory $resultPageFactory, \Sunarc\Splitorderpro\Api\Data\SplitattrInterfaceFactory $splitattrFactory, \Magento\Framework\Reflection\DataObjectProcessor $dataObjectProcessor, \Magento\Framework\Api\DataObjectHelper $dataObjectHelper, \Magento\Framework\App\Request\DataPersistorInterface $dataPersistor)
    {
        $this->___init();
        parent::__construct($context, $coreRegistry, $splitattrRepository, $resultPageFactory, $splitattrFactory, $dataObjectProcessor, $dataObjectHelper, $dataPersistor);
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
