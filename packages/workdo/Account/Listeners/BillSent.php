<?php

namespace Modules\Account\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Account\Entities\AccountUtility;
use Modules\Account\Entities\Bill;
use Modules\Account\Entities\BillAccount;
use Modules\Account\Entities\BillProduct;
use Modules\Account\Entities\ChartOfAccount;
use Modules\Account\Events\SentBill;
use Modules\ProductService\Entities\ProductService;

class BillSent
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    // public function handle(SentBill $event)
    // {

    //     $bill = $event->bill;


    //     // for chart of accounts data save

    //     //save for bill product data
    //     $bill_products = BillProduct::where('bill_id', $bill->id)->get();
    //     foreach ($bill_products as $bill_product) {
    //         $product = ProductService::find($bill_product->product_id);
    //         $totalTaxPrice = 0;
    //         $taxes = AccountUtility::tax($bill_product->tax);
    //         foreach ($taxes as $tax) {
    //             $taxPrice = AccountUtility::taxRate($tax->rate, $bill_product->price, $bill_product->quantity, $bill_product->discount);
    //             $totalTaxPrice += $taxPrice;
    //         }
    //         $itemAmount = ($bill_product->price * $bill_product->quantity) - ($bill_product->discount) + $totalTaxPrice;
    //         $data1 = [
    //             'account_id' => $product->expense_chartaccount_id,
    //             'transaction_type' => 'Debit',
    //             'transaction_amount' => $itemAmount,
    //             'reference' => 'Bill',
    //             'reference_id' => $bill->id,
    //             'reference_sub_id' => $product->id,
    //             'date' => $bill->bill_date,
    //         ];
    //         AccountUtility::addTransactionLines($data1);


    //     }
    //     //save for bill account data
    //     $bill_accounts =BillAccount::where('ref_id',$bill->id)->get();
    //     foreach ($bill_accounts as $bill_account)
    //     {
    //         $data2 = [
    //             'account_id' => $bill_account->chart_account_id,
    //             'transaction_type' => 'Debit',
    //             'transaction_amount' => $bill_account->price,
    //             'reference' => 'Bill Account',
    //             'reference_id' => $bill->id,
    //             'reference_sub_id' => $bill_account->id,
    //             'date' => $bill->bill_date,
    //         ];

    //         AccountUtility::addTransactionLines($data2);

    //     }
    // }
    
     public function handle(SentBill $event)
    {

        $bill = $event->bill;

        // Sauvegarde des données pour le chart of accounts

        // Sauvegarde des données des produits de la facture
        $bill_products = BillProduct::where('bill_id', $bill->id)->get();
        
        foreach ($bill_products as $bill_product) {
            $product = ProductService::find($bill_product->product_id);

            // Initialisation du prix total des taxes
            $totalTaxPrice = 0;

            // Récupération des taxes
            $taxes = AccountUtility::tax($bill_product->tax);

            foreach ($taxes as $tax) {
                // Vérification que la taxe n'est pas null et que la propriété 'rate' existe
                if ($tax !== null && property_exists($tax, 'rate')) {
                    $taxPrice = AccountUtility::taxRate($tax->rate, $bill_product->price, $bill_product->quantity, $bill_product->discount);
                    $totalTaxPrice += $taxPrice;
                } else {
                    \Log::error("Taxe manquante ou incorrecte pour le produit ID : " . $bill_product->product_id);
                }
            }

            // Calcul du montant total de l'article
            $itemAmount = ($bill_product->price * $bill_product->quantity) - $bill_product->discount + $totalTaxPrice;

            // Création des lignes de transaction
            if ($product !== null) {
                $data1 = [
                    'account_id' => $product->expense_chartaccount_id,
                    'transaction_type' => 'Debit',
                    'transaction_amount' => $itemAmount,
                    'reference' => 'Bill',
                    'reference_id' => $bill->id,
                    'reference_sub_id' => $product->id,
                    'date' => $bill->bill_date,
                ];

                // Ajout de la transaction
                AccountUtility::addTransactionLines($data1);
            } else {
                \Log::error("Produit non trouvé pour l'ID : " . $bill_product->product_id);
            }
        }

        // Sauvegarde des données des comptes liés à la facture
        $bill_accounts = BillAccount::where('ref_id', $bill->id)->get();

        foreach ($bill_accounts as $bill_account) {
            $data2 = [
                'account_id' => $bill_account->chart_account_id,
                'transaction_type' => 'Debit',
                'transaction_amount' => $bill_account->price,
                'reference' => 'Bill Account',
                'reference_id' => $bill->id,
                'reference_sub_id' => $bill_account->id,
                'date' => $bill->bill_date,
            ];

            // Ajout de la transaction
            AccountUtility::addTransactionLines($data2);
        }
    }
}
