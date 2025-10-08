<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentMethods = [
            [
                'name' => 'money',
                'display_name' => 'Dinheiro',
                'description' => 'Pagamento em dinheiro',
                'requires_change' => true,
                'requires_authorization' => false,
                'fee_percentage' => 0.00,
                'fee_fixed' => 0.00,
                'active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'debit_card',
                'display_name' => 'Cartão de Débito',
                'description' => 'Pagamento com cartão de débito',
                'requires_change' => false,
                'requires_authorization' => true,
                'fee_percentage' => 0.00,
                'fee_fixed' => 0.00,
                'active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'credit_card',
                'display_name' => 'Cartão de Crédito',
                'description' => 'Pagamento com cartão de crédito',
                'requires_change' => false,
                'requires_authorization' => true,
                'fee_percentage' => 2.50,
                'fee_fixed' => 0.00,
                'active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'pix',
                'display_name' => 'PIX',
                'description' => 'Pagamento via PIX',
                'requires_change' => false,
                'requires_authorization' => false,
                'fee_percentage' => 0.00,
                'fee_fixed' => 0.00,
                'active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'bank_transfer',
                'display_name' => 'Transferência Bancária',
                'description' => 'Pagamento via transferência bancária',
                'requires_change' => false,
                'requires_authorization' => true,
                'fee_percentage' => 0.00,
                'fee_fixed' => 0.00,
                'active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'check',
                'display_name' => 'Cheque',
                'description' => 'Pagamento com cheque',
                'requires_change' => false,
                'requires_authorization' => true,
                'fee_percentage' => 0.00,
                'fee_fixed' => 0.00,
                'active' => false,
                'sort_order' => 6,
            ],
            [
                'name' => 'voucher',
                'display_name' => 'Vale Alimentação/Refeição',
                'description' => 'Pagamento com vale alimentação ou refeição',
                'requires_change' => false,
                'requires_authorization' => true,
                'fee_percentage' => 1.50,
                'fee_fixed' => 0.00,
                'active' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($paymentMethods as $method) {
            PaymentMethod::updateOrCreate(
                ['name' => $method['name']],
                $method
            );
        }
    }
}
