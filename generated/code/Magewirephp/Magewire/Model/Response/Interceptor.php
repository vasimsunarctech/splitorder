<?php
namespace Magewirephp\Magewire\Model\Response;

/**
 * Interceptor class for @see \Magewirephp\Magewire\Model\Response
 */
class Interceptor extends \Magewirephp\Magewire\Model\Response implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magewirephp\Magewire\Helper\Functions $functionsHelper)
    {
        $this->___init();
        parent::__construct($functionsHelper);
    }

    /**
     * {@inheritdoc}
     */
    public function renderWithRootAttribute(array $data, bool $includeBody = true) : string
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'renderWithRootAttribute');
        return $pluginInfo ? $this->___callPlugins('renderWithRootAttribute', func_get_args(), $pluginInfo) : parent::renderWithRootAttribute($data, $includeBody);
    }
}
