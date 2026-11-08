<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Bring storefront package copy back in line with the capabilities that are
 * actually enforced by the ERP backend (PlanService::PLANS), and normalise the
 * feature list to a pipe-delimited format so phrases containing commas survive.
 */
return new class extends Migration
{
    public function up(): void
    {
        $packages = [
            'free' => [
                'features' => 'Fast POS Billing & Barcode Support | Thermal (80mm) & A4 Invoices | Cash & Card Split Payments | Real-Time Live Stock View | End-of-Day Sales Report',
                'max_users' => 2,
            ],
            'basic' => [
                'features' => 'High-Speed POS & Multi-Price Batches | Cashier Shift Control & Float Count | Dual-Location Showroom/Storeroom Stock | Purchases & Supplier GRN Tracking | Customer Credit Ledger & Return Bills | Single-Store Bin Card (Theft Audit) | Daily Gross Profit on Sales Report',
                'max_users' => 5,
            ],
            'pro' => [
                'features' => 'Inter-Branch Stock Transfers & Dispatch | Centralized Price Control & Batch Markups | Manager Real-Time Approval Requests | Financial Summary & Profit Tracking | Expense & Bank Account Management | Company Asset & Equipment Tracking | Multi-Branch Net Profit & Loss Reports | Granular Per-Module Permission Control | Phone & WhatsApp Priority Support',
                'max_users' => 20,
            ],
            'enterprise' => [
                'features' => 'Platform Security Audit Logging | Granular Per-Module Permission Control | Unlimited Branch & Warehouse Scaling | Service Master & Custom Invoicing | Guided Onboarding & Priority Support',
                'max_users' => -1,
            ],
        ];

        foreach ($packages as $code => $values) {
            DB::table('erp_packages')
                ->where('code', $code)
                ->update($values);
        }
    }

    public function down(): void
    {
        // Copy-only migration; no destructive rollback.
    }
};
