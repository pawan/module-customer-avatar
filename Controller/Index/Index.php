<?php

namespace Pawan\CustomerAvatar\Controller\Index;

use Magento\MediaStorage\Model\File\UploaderFactory;
use Magento\Customer\Model\Session;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Customer\Model\ResourceModel\CustomerRepository;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Psr\Log\LoggerInterface;

class Index extends Action implements HttpPostActionInterface
{
    /**
     * @var DirectoryList
     */
    public $directoryList;
    /**
     * @var Session
     */
    public $session;
    /**
     * @var CustomerRepository
     */
    public $customerRepository;
    /**
     * @var Filesystem
     */
    public $filesystem;
    /**
     * @var UploaderFactory
     */
    public $uploaderFactory;
    /**
     * @var LoggerInterface
     */
    public $logger;
    /**
     * @var RequestInterface
     */
    public $request;
    /**
     * @var Context
     */
    public $context;

    /**
     * Contoller class for upload customer avatar.
     *
     * @param Context $context
     * @param Session $session
     * @param DirectoryList $directoryList
     * @param Filesystem $filesystem
     * @param UploaderFactory $uploaderFactory
     * @param CustomerRepository $customerRepository
     * @param RequestInterface $request
     * @param LoggerInterface $logger
     */
    public function __construct(
        Context $context,
        Session $session,
        DirectoryList $directoryList,
        Filesystem $filesystem,
        UploaderFactory $uploaderFactory,
        CustomerRepository $customerRepository,
        RequestInterface $request,
        LoggerInterface $logger
    ) {
        parent::__construct($context);
        $this->context = $context;
        $this->session = $session;
        $this->directoryList = $directoryList;
        $this->filesystem = $filesystem;
        $this->uploaderFactory = $uploaderFactory;
        $this->customerRepository = $customerRepository;
        $this->request = $request;
        $this->logger = $logger;
    }
    /**
     * Controller for handling the default action of the CustomerAvatar module.
     *
     * This controller is responsible for processing requests to the index action
     * of the Pawan_CustomerAvatar module. Typically, this may be used to display
     * or manage customer avatar functionality.
     *
     * @category   Pawan
     * @package    Pawan_CustomerAvatar
     * @subpackage Controller
     */
    public function execute()
    {
        // @todo replace superglobal with request
        $result = [];

        if ($this->request->getFiles('user_picture')['name']) {
            try {

                // init uploader model.
                $uploader = $this->uploaderFactory->create(['fileId' => 'user_picture']);
                
                $uploader->setAllowedExtensions(['jpg', 'jpeg', 'png']);
                $uploader->setAllowRenameFiles(true);
                $uploader->setFilesDispersion(true);
                // get media directory
                $mediaDirectory = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA)
                ->getAbsolutePath('customer');

                // save the image to media directory
                $result = $uploader->save($mediaDirectory);
                $fname = $result['file'];

                $this->logger->info($fname);

                if ($this->session->isLoggedIn()) {
                    $id = $this->session->getCustomer()->getId();
                    $customerData = $this->customerRepository->getById($id);
                    $customerData->setCustomAttribute('customer_avatar', $fname);
                    $customerDataSave = $this->customerRepository->save($customerData);
                }
                $this->messageManager->addSuccess(__('Avatar Uploaded Successfully'));
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('customer/account/');

            } catch (Exception $e) {
                \Zend_Debug::dump($e->getMessage());
                $this->messageManager->addError(__('Avatar Not Uploaded Successfully'));
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('customer/account/');
            }
        }
    }
}
