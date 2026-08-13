<?php
/**
 * @author    Magebit <info@magebit.com>
 * @copyright Copyright (c) Magebit, Ltd. (https://magebit.com)
 * @license   MIT
 */
declare(strict_types=1);

namespace Magebit\McpInventoryTools\Model\Stock;

use Magebit\McpCatalogTools\Api\SingleSourceModeCheckerInterface;
use Magento\InventoryCatalogApi\Model\IsSingleSourceModeInterface;

/**
 * MSI-backed replacement for the catalog module's optimistic default. Lets
 * `catalog.product.stock.set` warn when a legacy write would silently resolve
 * to the default source.
 */
class MsiSingleSourceModeChecker implements SingleSourceModeCheckerInterface
{
    /**
     * @param IsSingleSourceModeInterface $isSingleSourceMode
     */
    public function __construct(
        private readonly IsSingleSourceModeInterface $isSingleSourceMode
    ) {
    }

    /**
     * @inheritDoc
     */
    public function isSingleSourceMode(): bool
    {
        return $this->isSingleSourceMode->execute();
    }
}
