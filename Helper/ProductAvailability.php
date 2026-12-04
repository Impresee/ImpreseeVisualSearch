<?php
namespace ImpreseeAI\ImpreseeVisualSearch\Helper;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;

class ProductAvailability
{
    private $productRepository;
    private $storeManager;

    public function __construct(
        ProductRepositoryInterface $productRepository,
        StoreManagerInterface $storeManager
    ) {
        $this->productRepository = $productRepository;
        $this->storeManager = $storeManager;
    }

    public function isAvailable(int $productId): bool
    {
        $store = $this->storeManager->getStore();
        try {
            $product = $this->productRepository->getById($productId, false, $store->getId());
        } catch (NoSuchEntityException $e) {
            return false;
        }

        return (int)$product->getVisibility() !== Visibility::VISIBILITY_NOT_VISIBLE
            && in_array($store->getWebsiteId(), $product->getWebsiteIds())
            && $product->isSaleable();
    }
}
