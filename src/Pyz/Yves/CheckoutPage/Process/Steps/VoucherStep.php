<?php

namespace Pyz\Yves\CheckoutPage;

use Spryker\Shared\Kernel\Transfer\AbstractTransfer;
use Spryker\Yves\StepEngine\Dependency\Step\StepWithBreadcrumbInterface;
use SprykerShop\Yves\CheckoutPage\Process\Steps\AbstractBaseStep;

class VoucherStep extends AbstractBaseStep implements StepWithBreadcrumbInterface
{

    /**
     * @inheritDoc
     */
    public function requireInput(AbstractTransfer $dataTransfer)
    {
        // TODO: Implement requireInput() method.
    }

    /**
     * @inheritDoc
     */
    public function postCondition(AbstractTransfer $dataTransfer)
    {
        // TODO: Implement postCondition() method.
    }

    public function getBreadcrumbItemTitle()
    {
        // TODO: Implement getBreadcrumbItemTitle() method.
    }

    public function isBreadcrumbItemEnabled(AbstractTransfer $dataTransfer)
    {
        // TODO: Implement isBreadcrumbItemEnabled() method.
    }

    public function isBreadcrumbItemHidden(AbstractTransfer $dataTransfer)
    {
        // TODO: Implement isBreadcrumbItemHidden() method.
    }
}
