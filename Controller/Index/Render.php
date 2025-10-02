<?php
namespace Pawan\CustomerAvatar\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Filesystem\DirectoryList;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Customer\Model\Session as CustomerSession;

class Render extends Action
{
    protected $directoryList;
    protected $fileFactory;
    protected $customerSession;

    public function __construct(
        Context $context,
        DirectoryList $directoryList,
        FileFactory $fileFactory,
        CustomerSession $customerSession
    ) {
        $this->directoryList = $directoryList;
        $this->fileFactory = $fileFactory;
        $this->customerSession = $customerSession;
        parent::__construct($context);
    }

    public function execute()
    {
        if (!$this->customerSession->isLoggedIn()) {
            return $this->_redirect('/');
        }
        
        $customerAvatar = $this->customerSession->getCustomer()->getData('customer_avatar');

        $filePath = $this->directoryList->getPath('media') . '/customer' . $customerAvatar;
        // @todo replace file_exists, file_get_contents and filesize with proper Magento methods
        if (file_exists($filePath)) {
            $content = file_get_contents($filePath);
            $this->getResponse()
                ->setHeader('Content-Type', mime_content_type($filePath))
                ->setHeader('Content-Length', filesize($filePath))
                ->setBody($content);
            return;
        }

        $this->_redirect('/');
    }
}
