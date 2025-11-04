<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Yves\CheckoutPage\Process\Steps;

use Generated\Shared\Transfer\DiscountTransfer;
use Generated\Shared\Transfer\QuoteTransfer;
use Spryker\Shared\Kernel\Transfer\AbstractTransfer;
use Spryker\Yves\StepEngine\Dependency\Step\StepWithBreadcrumbInterface;
use SprykerShop\Yves\CheckoutPage\Dependency\Client\CheckoutPageToCalculationClientInterface;
use SprykerShop\Yves\CheckoutPage\Process\Steps\AbstractBaseStep;
use Symfony\Component\HttpFoundation\Request;

class VoucherStep extends AbstractBaseStep implements StepWithBreadcrumbInterface
{
    public function __construct(
        protected CheckoutPageToCalculationClientInterface $calculationClient,
        $stepRoute,
        $escapeRoute,
    ) {
        parent::__construct($stepRoute, $escapeRoute);
    }

    /**
     * @inheritDoc
     */
    public function requireInput(AbstractTransfer $dataTransfer): bool
    {
        return true;
    }

    /**
     * @inheritDoc
     */
    public function postCondition(AbstractTransfer $dataTransfer): bool
    {
        return true;
    }

    public function getBreadcrumbItemTitle(): string
    {
        return 'checkout.steps.voucher';
    }

    public function isBreadcrumbItemEnabled(AbstractTransfer $dataTransfer): bool
    {
        return $this->postCondition($dataTransfer);
    }

    public function isBreadcrumbItemHidden(AbstractTransfer $dataTransfer): bool
    {
        return !$this->requireInput($dataTransfer);
    }

    /**
     * @param \Symfony\Component\HttpFoundation\Request $request
     * @param \Generated\Shared\Transfer\QuoteTransfer $quoteTransfer
     *
     * @return \Generated\Shared\Transfer\QuoteTransfer
     */
    public function execute(Request $request, AbstractTransfer $quoteTransfer): QuoteTransfer
    {
        $discountTransfer = new DiscountTransfer();
        $discountTransfer->setVoucherCode($quoteTransfer->getVoucher());
        $quoteTransfer->addVoucherDiscount($discountTransfer);

        return $quoteTransfer;
    }
}
