<?php

namespace Pyz\Yves\CheckoutPage\Controller;

use Spryker\Yves\Kernel\View\View;
use SprykerShop\Yves\CheckoutPage\Controller\CheckoutController as SprykerCheckoutController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

class CheckoutController extends SprykerCheckoutController
{
    public function voucherAction(Request $request): RedirectResponse|View
    {
        $response = $this->createStepProcess()->process(
            $request,
            $this->getFactory()
                ->createCheckoutFormFactory()
                ->createShipmentFormCollection(),
        );
        if (!is_array($response)) {
            return $response;
        }
        return $this->view($response, [], '@CheckoutPage/views/voucher/voucher.twig');
    }
}
