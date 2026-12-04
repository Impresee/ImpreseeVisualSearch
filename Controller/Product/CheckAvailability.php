<?php
namespace ImpreseeAI\ImpreseeVisualSearch\Controller\Product;

use ImpreseeAI\ImpreseeVisualSearch\Helper\ProductAvailability;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;

class CheckAvailability implements HttpGetActionInterface
{
    private $request;
    private $jsonFactory;
    private $availability;

    public function __construct(
        RequestInterface $request,
        JsonFactory $jsonFactory,
        ProductAvailability $availability
    ) {
        $this->request = $request;
        $this->jsonFactory = $jsonFactory;
        $this->availability = $availability;
    }

    public function execute(): Json
    {
        $productId = filter_var(
            $this->request->getParam('productId'),
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $available = $productId !== false && $this->availability->isAvailable($productId);

        return $this->jsonFactory->create()
            ->setHeader('Cache-Control', 'no-store', true)
            ->setData(['available' => $available]);
    }
}
