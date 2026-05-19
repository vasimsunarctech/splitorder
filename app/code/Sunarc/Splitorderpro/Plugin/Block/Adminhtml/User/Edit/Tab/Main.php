<?php

namespace Sunarc\Splitorderpro\Plugin\Block\Adminhtml\User\Edit\Tab;

class Main
{
    
    protected $helperData;
    /**
     * @var \Magento\Framework\Registry
     */
    protected $userFactory;
    protected $_registry;
    public function __construct(
        \Sunarc\Splitorderpro\Helper\Data $helperData,
        \Magento\User\Model\UserFactory $userFactory,
        \Magento\Framework\Registry $registry
    ) {
        $this->helperData = $helperData;
        $this->userFactory = $userFactory;
        $this->_registry = $registry;
    }
    /**
     * Get form HTML
     *
     * @return string
     */
    public function aroundGetFormHtml(
        \Magento\User\Block\User\Edit\Tab\Main $subject,
        \Closure $proceed
    ) {
        $model = $this->_registry->registry('permissions_user');
        $form = $subject->getForm();
        if (is_object($form)) {
            if ($this->helperData->canRestrictBySplitAttribute($model)) {
                $fieldset = $form->addFieldset('splitattribute_restrictions_fieldset', ['legend' => __('Restrict user')]);
                // Gather our existing categories
                $currentCategories = $this->_getExistingCategories($model);
                $fieldset->addField(
                    'splitattribute_restrictions',
                    'multiselect',
                    [
                        'name' => 'splitattribute_restrictions[]',
                        'label' => __('Restrict by Fulfilment Location'),
                        'id' => 'splitattribute_restrictions',
                        'title' => __('Restrict user'),
                        'value' => $currentCategories,//for selected value
                        'values' => $this->helperData->getProductAttributeValuesForForm()//for all options
                    ]
                );
                 $subject->setForm($form);
            }
        }
        return $proceed();
    }
    /**
     * @param $model
     * @return array
     */
    private function _getExistingCategories($model)
    {
        // Get our collection
        $user =$this->userFactory->create()->getCollection()
            ->addFieldToSelect('splitattribute_restrictions')
            ->addFieldToFilter('user_id', $model->getUserId());
        // Setup our placeholder for the array of categories needed to set back on the value of the multiselect
        $itemList = [];
        foreach ($user as $_item) {
            $itemList = $_item['splitattribute_restrictions'];
        }
        return $itemList;
    }
}
