<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Yves\CheckoutPage\Form;

use Pyz\Yves\CheckoutPage\Form\Steps\VoucherForm;
use Spryker\Yves\StepEngine\Form\FormCollectionHandlerInterface;
use SprykerShop\Yves\CheckoutPage\Form\FormFactory as SprykerFormFactory;

class FormFactory extends SprykerFormFactory
{
    public function getVoucherForm(): string
    {
        return VoucherForm::class;
    }

    public function createVoucherFormCollection(): FormCollectionHandlerInterface
    {
        return $this->createFormCollection(
            [
                $this->getVoucherForm(),
            ],
        );
    }
}
