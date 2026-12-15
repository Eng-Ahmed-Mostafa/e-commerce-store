<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PaymobService
{
    /**
     * The fields Paymob concatenates (in this exact order) before hashing the
     * callback payload with the HMAC secret.
     *
     * @see https://docs.paymob.com/docs/hmac-calculation
     */
    protected const HMAC_FIELDS = [
        'amount_cents',
        'created_at',
        'currency',
        'error_occured',
        'has_parent_transaction',
        'id',
        'integration_id',
        'is_3d_secure',
        'is_auth',
        'is_capture',
        'is_refunded',
        'is_standalone_payment',
        'is_voided',
        'order.id',
        'owner',
        'pending',
        'source_data.pan',
        'source_data.sub_type',
        'source_data.type',
        'success',
    ];

    protected ?string $baseUrl;

    protected ?string $apiKey;

    protected ?string $integrationId;

    public function __construct()
    {
        $this->baseUrl = config('services.paymob.base_url');
        $this->apiKey = config('services.paymob.api_key');
        $this->integrationId = config('services.paymob.integration_id');
    }

    public function authenticate()
    {
        $response = Http::post("$this->baseUrl/auth/tokens", [
            'api_key' => $this->apiKey,
        ]);

        return $response->json()['token'] ?? null;
    }

    public function registerOrder($authToken, $amountCents, $merchantOrderId)
    {
        $response = Http::post("$this->baseUrl/ecommerce/orders", [
            'auth_token' => $authToken,
            'delivery_needed' => 'false',
            'amount_cents' => $amountCents,
            'currency' => 'EGP',
            'merchant_order_id' => $merchantOrderId,
            'items' => []
        ]);

        $data = $response->json();

        if (!$response->successful() || !isset($data['id'])) {
            throw new \Exception('Error registering order with Paymob: ' . json_encode($data));
        }

        return $data['id']; // رجع فقط ID الطلب من Paymob
    }


    public function getPaymentKey($authToken, $amountCents, $orderId, $billingData)
    {
        $response = Http::post("$this->baseUrl/acceptance/payment_keys", [
            'auth_token' => $authToken,
            'amount_cents' => $amountCents,
            'expiration' => 3600,
            'order_id' => $orderId,
            'billing_data' => $billingData,
            'currency' => 'EGP',
            'integration_id' => $this->integrationId,
        ]);

        return $response->json()['token'] ?? null;
    }

    /**
     * Verify the HMAC signature Paymob sends with a transaction callback.
     *
     * The signature is a SHA-512 HMAC over the transaction fields in the order
     * Paymob defines, keyed with the account's HMAC secret. Without this check
     * anyone who knows the callback URL can post a "success" payload and mark
     * an order as paid.
     */
    public function verifyCallbackSignature(array $payload, ?string $signature): bool
    {
        $secret = config('services.paymob.hmac_secret');

        if (empty($secret) || empty($signature)) {
            return false;
        }

        $concatenated = '';

        foreach (self::HMAC_FIELDS as $field) {
            $value = data_get($payload, $field);

            if (is_bool($value)) {
                $value = $value ? 'true' : 'false';
            }

            $concatenated .= $value === null ? '' : (string) $value;
        }

        return hash_equals(hash_hmac('sha512', $concatenated, $secret), strtolower($signature));
    }
}
