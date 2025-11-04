<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace Pyz\Yves\CheckoutPage\Form\Steps;

use Spryker\Yves\Kernel\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * @method \Pyz\Yves\CheckoutPage\CheckoutPageConfig getConfig()
 */
class VoucherForm extends AbstractType
{
    public const string FIELD_ID_VOUCHER_CODE = 'voucher-code';

    public const string VOUCHER_PROPERTY_PATH = 'voucher';

    public function buildForm(FormBuilderInterface $builder, array $options): self
    {
        $builder->add(
            static::FIELD_ID_VOUCHER_CODE,
            TextType::class,
            [
                'required' => true,
                'property_path' => static::VOUCHER_PROPERTY_PATH,
                'constraints' => [
                    new NotBlank(),
                ],
                'label' => false,
            ],
        );

        return $this;
    }
}
