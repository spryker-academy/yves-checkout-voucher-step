<?php

namespace Pyz\Yves\CheckoutPage\Controller;

use Spryker\Yves\Kernel\View\View;
use SprykerShop\Yves\CheckoutPage\Controller\CheckoutController as SprykerCheckoutController;
use Symfony\Component\HttpFoundation\Request;

class CheckoutController extends SprykerCheckoutController
{
    public function voucherAction(Request $request): View
    {
        return $this->view([], [], '@CheckoutPage/views/voucher/voucher.twig');
    }
}
