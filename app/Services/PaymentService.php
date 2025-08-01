<?php

namespace App\Services;

use Exception;

class PaymentService
{
    /**
     * Process payment through configured gateway.
     */
    public function processPayment(array $data): array
    {
        $gateway = config('app.payment_gateway', 'stripe');

        try {
            switch ($gateway) {
                case 'stripe':
                    return $this->processStripePayment($data);
                case 'paypal':
                    return $this->processPayPalPayment($data);
                default:
                    return $this->processMockPayment($data);
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Process Stripe payment.
     */
    protected function processStripePayment(array $data): array
    {
        // Mock Stripe implementation
        // In real implementation, you would use Stripe SDK
        
        // Simulate payment processing
        $success = rand(1, 100) > 5; // 95% success rate for demo

        if ($success) {
            return [
                'success' => true,
                'payment_id' => 'stripe_' . uniqid(),
                'fee_amount' => $data['amount'] * 0.029 + 0.30, // Stripe fees
                'metadata' => [
                    'gateway' => 'stripe',
                    'processed_at' => now()->toISOString(),
                ],
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Payment declined by bank',
            ];
        }
    }

    /**
     * Process PayPal payment.
     */
    protected function processPayPalPayment(array $data): array
    {
        // Mock PayPal implementation
        // In real implementation, you would use PayPal SDK
        
        // Simulate payment processing
        $success = rand(1, 100) > 3; // 97% success rate for demo

        if ($success) {
            return [
                'success' => true,
                'payment_id' => 'paypal_' . uniqid(),
                'fee_amount' => $data['amount'] * 0.034 + 0.49, // PayPal fees
                'metadata' => [
                    'gateway' => 'paypal',
                    'processed_at' => now()->toISOString(),
                ],
            ];
        } else {
            return [
                'success' => false,
                'error' => 'PayPal payment failed',
            ];
        }
    }

    /**
     * Process mock payment for development.
     */
    protected function processMockPayment(array $data): array
    {
        // Always successful for development
        return [
            'success' => true,
            'payment_id' => 'mock_' . uniqid(),
            'fee_amount' => 0,
            'metadata' => [
                'gateway' => 'mock',
                'processed_at' => now()->toISOString(),
                'note' => 'This is a mock payment for development',
            ],
        ];
    }

    /**
     * Refund a payment.
     */
    public function refundPayment(string $paymentId, float $amount): array
    {
        // Mock refund implementation
        return [
            'success' => true,
            'refund_id' => 'refund_' . uniqid(),
            'amount' => $amount,
            'processed_at' => now()->toISOString(),
        ];
    }

    /**
     * Get payment details.
     */
    public function getPaymentDetails(string $paymentId): array
    {
        // Mock payment details
        return [
            'payment_id' => $paymentId,
            'status' => 'completed',
            'amount' => 100.00,
            'currency' => 'USD',
            'created_at' => now()->subHours(2)->toISOString(),
        ];
    }
}
