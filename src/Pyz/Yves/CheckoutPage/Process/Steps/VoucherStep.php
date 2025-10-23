<?php

namespace Pyz\Yves\CheckoutPage\Process\Steps;

use Spryker\Shared\Kernel\Transfer\AbstractTransfer;
use Spryker\Yves\StepEngine\Dependency\Step\StepWithBreadcrumbInterface;
use SprykerShop\Yves\CheckoutPage\Dependency\Client\CheckoutPageToCalculationClientInterface;
use SprykerShop\Yves\CheckoutPage\Process\Steps\AbstractBaseStep;

class VoucherStep extends AbstractBaseStep implements StepWithBreadcrumbInterface
{
    public function __construct(
        protected CheckoutPageToCalculationClientInterface $calculationClient,
        $stepRoute,
        $escapeRoute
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
        return 'Voucher';
    }

    public function isBreadcrumbItemEnabled(AbstractTransfer $dataTransfer): bool
    {
        return $this->postCondition($dataTransfer);
    }

    public function isBreadcrumbItemHidden(AbstractTransfer $dataTransfer): bool
    {
        return !$this->requireInput($dataTransfer);
    }
}
