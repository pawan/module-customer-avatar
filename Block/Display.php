<?php
namespace Pawan\CustomerAvatar\Block;

use Magento\Customer\Model\Session;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Customer\Model\ResourceModel\CustomerRepository;

class Display extends \Magento\Framework\View\Element\Template
{
    /**
     * @var StoreManagerInterface
     */
    private $storeManager;
    /**
     * @var Session
     */
    private $customerSession;
    /**
     * @var CustomerRepository
     */
    private $customerRepository;

    /**
     * Block class for displaying customer avatar.
     *
     * @param StoreManagerInterface $storeManager
     * @param Session $customerSession
     * @param CustomerRepository $customerRepository
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param array $data
     */
    public function __construct(
        StoreManagerInterface $storeManager,
        Session $customerSession,
        CustomerRepository $customerRepository,
        \Magento\Framework\View\Element\Template\Context $context,
        array $data = [],
    ) {
        parent::__construct($context, $data);
        $this->customerSession = $customerSession;
        $this->storeManager = $storeManager;
        $this->customerRepository = $customerRepository;
    }
     /**
      * Get Ajax Url
      */
    public function getAjaxUrl()
    {
        return $this->getUrl("customeravatar/index/index"); // Controller Url
    }
     /**
      * Get Media Url
      */
    public function getMediaUrl()
    {
        return $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
    }
    /**
     * Get Avatar Image
     */
    public function getAvatarImage()
    {
        $customerId = $this->customerSession->getCustomer()->getId();
        $customerData = $this->customerRepository->getById($customerId);
        return $this->customerSession->getCustomer()->getCustomerAvatar();
    }
}
