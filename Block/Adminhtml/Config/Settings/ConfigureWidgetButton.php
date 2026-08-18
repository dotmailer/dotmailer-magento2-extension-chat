<?php

namespace Dotdigitalgroup\Chat\Block\Adminhtml\Config\Settings;

use Dotdigitalgroup\Chat\Model\Config;
use Dotdigitalgroup\Email\Helper\OauthValidator;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Button;
use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\Exception\LocalizedException;

class ConfigureWidgetButton extends Field
{
    /**
     * @var Config
     */
    private $config;

    /**
     * @var OauthValidator
     */
    private $oauthValidator;

    /**
     * ButtonField constructor.
     *
     * @param Context $context
     * @param Config $config
     * @param OauthValidator $oauthValidator
     * @param array $data
     */
    public function __construct(
        Context $context,
        Config $config,
        OauthValidator $oauthValidator,
        array $data = []
    ) {
        $this->config = $config;
        $this->oauthValidator = $oauthValidator;
        parent::__construct($context, $data);
    }

    /**
     * Returns the class name based on API Creds validation
     *
     * @return string
     */
    public function getCssClass()
    {
        if ($this->config->getApiSpaceId()) {
            return 'ddg-enabled-button';
        }
        return 'ddg-disabled-button';
    }

    /**
     * Get HTML element
     *
     * @param AbstractElement $element
     * @return string
     * @throws LocalizedException
     */
    public function _getElementHtml(AbstractElement $element)
    {
        $block = $this->getLayout()->createBlock(Button::class);
        /** @var \Magento\Framework\View\Element\AbstractBlock $block */
        return $block->setType('button')
            ->setLabel(__('Configure'))
            ->setOnClick(sprintf("window.open('%s','_blank')", $this->getButtonUrl()))
            ->setData('class', $this->getCssClass())
            ->toHtml();
    }

    /**
     * Removes use Default Checkbox
     *
     * @param AbstractElement $element
     * @return string
     */
    public function render(AbstractElement $element)
    {
        $element->unsScope()->unsCanUseWebsiteValue()->unsCanUseDefaultValue();
        return parent::render($element);
    }

    /**
     * Returns the Url to Configure Chat Widget
     *
     * @return string
     * @throws LocalizedException
     */
    private function getButtonUrl()
    {
        return $this->getEcAuthorisedUrl($this->config->getConfigureChatWidgetUrl());
    }

    /**
     * Get Dotdigital authorised url
     *
     * @param string $url
     * @return string
     */
    private function getEcAuthorisedUrl($url)
    {
        return $this->oauthValidator->createAuthorisedEcUrl($url, 'false');
    }
}
