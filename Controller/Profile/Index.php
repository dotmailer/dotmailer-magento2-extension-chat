<?php

namespace Dotdigitalgroup\Chat\Controller\Profile;

use Dotdigitalgroup\Chat\Model\Profile\ProfileIdValidator;
use Dotdigitalgroup\Chat\Model\Profile\UpdateChatProfile;
use Dotdigitalgroup\Email\Logger\Logger;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\HTTP\PhpEnvironment\Response;

class Index implements HttpPostActionInterface
{
    /**
     * @var UpdateChatProfile
     */
    private $chatProfile;

    /**
     * @var Response
     */
    private $response;

    /**
     * @var RequestInterface
     */
    private $request;

    /**
     * @var ProfileIdValidator
     */
    private $profileIdValidator;

    /**
     * @var Logger
     */
    private $logger;

    /**
     * Profile constructor
     *
     * @param Context $context
     * @param UpdateChatProfile $chatProfile
     * @param ProfileIdValidator $profileIdValidator
     * @param Logger $logger
     */
    public function __construct(
        Context $context,
        UpdateChatProfile $chatProfile,
        ProfileIdValidator $profileIdValidator,
        Logger $logger
    ) {
        $this->chatProfile = $chatProfile;
        $this->profileIdValidator = $profileIdValidator;
        $this->logger = $logger;
        $this->request = $context->getRequest();
        $this->response = $context->getResponse();
    }

    /**
     * Update the user's profile with Chat
     *
     * @return Response
     */
    public function execute(): Response
    {
        $profileId = $this->request->getParam('profileId');
        if (!$this->profileIdValidator->isValid($profileId)) {
            $this->response->setHttpResponseCode(400);
            return $this->response;
        }

        try {
            $this->chatProfile->update($profileId);
        } catch (\Throwable $e) {
            $this->logger->error('Error updating Chat profile', [
                'code' => $e->getCode(),
                'message' => $e->getMessage(),
            ]);
            $this->response->setHttpResponseCode(500);
            return $this->response;
        }

        $this->response->setHttpResponseCode(204);
        return $this->response;
    }
}
