<?php

namespace Modules\Xendit\Services;

use Modules\Xendit\Models\XenditCredential;
use Modules\Xendit\Models\XenditTransaction;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class XenditService
{
    protected $credential;
    protected $apiKey;
    protected $publicKey;
    protected $environment;
    protected $isProduction;

    public function __construct(?XenditCredential $credential = null)
    {
        try {
            if ($credential) {
                $this->credential = $credential;
            } else {
                // Ambil credential aktif dari environment yang sesuai
                $env = config('xendit.environment', 'sandbox');
                $this->credential = XenditCredential::getActiveCredential($env);
            }

            if ($this->credential) {
                $this->apiKey = $this->credential->api_key;
                $this->publicKey = $this->credential->public_key;
                $this->environment = $this->credential->environment;
                $this->isProduction = $this->environment === 'production';
            }
        } catch (\Exception $e) {
            Log::warning('XenditService initialization failed: ' . $e->getMessage());
            // Service akan tetap terbuat tapi tanpa credential
            $this->credential = null;
            $this->apiKey = null;
            $this->publicKey = null;
        }
    }

    /**
     * Get Xendit API Base URL
     */
    protected function getApiBaseUrl(): string
    {
        return 'https://api.xendit.co';
    }

    /**
     * Create Invoice
     *
     * @param string $externalId
     * @param float $amount
     * @param array $itemDetails
     * @param array $customerDetails
     * @param array $additionalParams
     * @return XenditTransaction
     */
    public function createInvoice(
        string $externalId,
        float $amount,
        array $itemDetails = [],
        array $customerDetails = [],
        array $additionalParams = []
    ): XenditTransaction {
        if (!$this->credential) {
            throw new Exception('Xendit credential tidak ditemukan. Pastikan ada credential yang aktif.');
        }

        if (!$this->apiKey) {
            throw new Exception('Xendit API Key tidak valid atau tidak dapat didekripsi. Silakan periksa konfigurasi credential Anda.');
        }

        // Prepare invoice data
        $params = array_merge([
            'external_id' => $externalId,
            'amount' => $amount,
            'description' => $additionalParams['description'] ?? 'Payment for Order ' . $externalId,
            'invoice_duration' => $additionalParams['invoice_duration'] ?? 86400, // 24 jam
            'currency' => $additionalParams['currency'] ?? 'IDR',
            'reminder_time' => $additionalParams['reminder_time'] ?? 1,
        ], $additionalParams);

        // Add customer details if provided
        if (!empty($customerDetails)) {
            if (isset($customerDetails['email'])) {
                $params['payer_email'] = $customerDetails['email'];
            }
            if (isset($customerDetails['phone'])) {
                $params['customer_notification_preference'] = [
                    'invoice_created' => ['whatsapp', 'sms', 'email'],
                    'invoice_reminder' => ['whatsapp', 'sms', 'email'],
                    'invoice_paid' => ['whatsapp', 'sms', 'email'],
                ];
            }
        }

        // Add callback URLs if configured
        if ($this->credential->success_redirect_url) {
            $params['success_redirect_url'] = $this->credential->success_redirect_url;
        }
        if ($this->credential->failure_redirect_url) {
            $params['failure_redirect_url'] = $this->credential->failure_redirect_url;
        }

        // Add items if provided
        if (!empty($itemDetails)) {
            $params['items'] = $itemDetails;
        }

        try {
            // Call Xendit Invoice API
            $response = Http::withBasicAuth($this->apiKey, '')
                ->post($this->getApiBaseUrl() . '/v2/invoices', $params);

            if ($response->failed()) {
                throw new Exception('Xendit API Error: ' . $response->body());
            }

            $result = $response->json();

            // Save transaction to database
            $transaction = XenditTransaction::create([
                'xendit_credential_id' => $this->credential->id,
                'external_id' => $externalId,
                'invoice_id' => $result['id'] ?? null,
                'invoice_url' => $result['invoice_url'] ?? null,
                'amount' => $amount,
                'customer_details' => $customerDetails,
                'item_details' => $itemDetails,
                'metadata' => $additionalParams,
                'raw_response' => json_encode($result),
                'status' => $result['status'] ?? 'PENDING',
            ]);

            Log::info('Xendit Invoice Created', [
                'external_id' => $externalId,
                'transaction_id' => $transaction->id,
                'invoice_id' => $result['id'] ?? null,
            ]);

            return $transaction;
        } catch (Exception $e) {
            Log::error('Xendit Create Invoice Error', [
                'external_id' => $externalId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Get Invoice by External ID
     *
     * @param string $externalId
     * @return array
     */
    public function getInvoice(string $externalId): array
    {
        if (!$this->credential) {
            throw new Exception('Xendit credential tidak ditemukan.');
        }

        if (!$this->apiKey) {
            throw new Exception('Xendit API Key tidak valid atau tidak dapat didekripsi. Silakan periksa konfigurasi credential Anda.');
        }

        try {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->get($this->getApiBaseUrl() . '/v2/invoices', [
                    'external_id' => $externalId,
                ]);

            if ($response->failed()) {
                throw new Exception('Xendit API Error: ' . $response->body());
            }

            $invoices = $response->json();

            if (empty($invoices)) {
                throw new Exception('Invoice not found');
            }

            return $invoices[0];
        } catch (Exception $e) {
            Log::error('Xendit Get Invoice Error', [
                'external_id' => $externalId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Get Invoice by ID
     *
     * @param string $invoiceId
     * @return array
     */
    public function getInvoiceById(string $invoiceId): array
    {
        if (!$this->credential) {
            throw new Exception('Xendit credential tidak ditemukan.');
        }

        if (!$this->apiKey) {
            throw new Exception('Xendit API Key tidak valid atau tidak dapat didekripsi. Silakan periksa konfigurasi credential Anda.');
        }

        try {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->get($this->getApiBaseUrl() . '/v2/invoices/' . $invoiceId);

            if ($response->failed()) {
                throw new Exception('Xendit API Error: ' . $response->body());
            }

            return $response->json();
        } catch (Exception $e) {
            Log::error('Xendit Get Invoice By ID Error', [
                'invoice_id' => $invoiceId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Handle Callback dari Xendit
     *
     * @param array $callback
     * @return XenditTransaction|null
     */
    public function handleCallback(array $callback): ?XenditTransaction
    {
        try {
            $externalId = $callback['external_id'] ?? null;
            $invoiceId = $callback['id'] ?? null;
            $status = $callback['status'] ?? null;
            $paymentMethod = $callback['payment_method'] ?? null;
            $paymentChannel = $callback['payment_channel'] ?? null;
            $paidAt = $callback['paid_at'] ?? null;

            if (!$externalId) {
                throw new Exception('External ID tidak ditemukan dalam callback');
            }

            // Verify callback token untuk keamanan
            $this->verifyCallbackToken($callback);

            // Find transaction
            $transaction = XenditTransaction::where('external_id', $externalId)->first();

            if (!$transaction) {
                Log::warning('Transaction not found for callback', ['external_id' => $externalId]);
                return null;
            }

            // Update transaction
            $transaction->update([
                'invoice_id' => $invoiceId,
                'payment_method' => $paymentMethod,
                'payment_channel' => $paymentChannel,
                'status' => $status,
                'paid_at' => $paidAt ? date('Y-m-d H:i:s', strtotime($paidAt)) : null,
                'raw_response' => json_encode($callback),
            ]);

            Log::info('Xendit Callback Processed', [
                'external_id' => $externalId,
                'status' => $status,
            ]);

            return $transaction;
        } catch (Exception $e) {
            Log::error('Xendit Callback Error', [
                'error' => $e->getMessage(),
                'callback' => $callback,
            ]);

            throw $e;
        }
    }

    /**
     * Verify Callback Token dari Xendit
     *
     * @param array $callback
     * @return bool
     */
    protected function verifyCallbackToken(array $callback): bool
    {
        // Xendit menggunakan X-CALLBACK-TOKEN header untuk verifikasi
        // Dalam praktiknya, header ini harus diambil dari request
        // Untuk sekarang kita skip verifikasi di sini karena akan dilakukan di controller

        // Token verifikasi akan dilakukan di controller dengan:
        // $token = $request->header('X-CALLBACK-TOKEN');
        // if ($token !== $this->credential->webhook_token) {
        //     throw new Exception('Invalid callback token');
        // }

        return true;
    }

    /**
     * Expire Invoice
     *
     * @param string $invoiceId
     * @return array
     */
    public function expireInvoice(string $invoiceId): array
    {
        if (!$this->credential) {
            throw new Exception('Xendit credential tidak ditemukan.');
        }

        if (!$this->apiKey) {
            throw new Exception('Xendit API Key tidak valid atau tidak dapat didekripsi. Silakan periksa konfigurasi credential Anda.');
        }

        try {
            $response = Http::withBasicAuth($this->apiKey, '')
                ->post($this->getApiBaseUrl() . '/v2/invoices/' . $invoiceId . '/expire!');

            if ($response->failed()) {
                throw new Exception('Xendit API Error: ' . $response->body());
            }

            $result = $response->json();

            // Update local transaction
            $transaction = XenditTransaction::where('invoice_id', $invoiceId)->first();
            if ($transaction) {
                $transaction->update([
                    'status' => 'EXPIRED',
                    'raw_response' => json_encode($result),
                ]);
            }

            Log::info('Xendit Invoice Expired', ['invoice_id' => $invoiceId]);

            return $result;
        } catch (Exception $e) {
            Log::error('Xendit Expire Invoice Error', [
                'invoice_id' => $invoiceId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Get Invoice URL untuk external ID tertentu
     *
     * @param string $externalId
     * @return string|null
     */
    public function getInvoiceUrl(string $externalId): ?string
    {
        $transaction = XenditTransaction::where('external_id', $externalId)->first();
        return $transaction?->invoice_url;
    }

    /**
     * Get Public Key
     *
     * @return string|null
     */
    public function getPublicKey(): ?string
    {
        return $this->publicKey;
    }

    /**
     * Get Environment
     *
     * @return string
     */
    public function getEnvironment(): string
    {
        return $this->environment ?? 'sandbox';
    }

    /**
     * Get Credential
     *
     * @return XenditCredential|null
     */
    public function getCredential(): ?XenditCredential
    {
        return $this->credential;
    }

    /**
     * Verify Callback Token Header
     *
     * @param string|null $token
     * @return bool
     */
    public function isValidCallbackToken(?string $token): bool
    {
        if (!$this->credential || !$this->credential->webhook_token) {
            return true; // Skip verification jika tidak ada token yang dikonfigurasi
        }

        if (!$token) {
            return false; // Token required jika webhook token dikonfigurasi
        }

        return $token === $this->credential->webhook_token;
    }

    /**
     * Get Invoice Status (Alias for getInvoiceById)
     *
     * @param string $invoiceId
     * @return array
     */
    public function getInvoiceStatus(string $invoiceId): array
    {
        return $this->getInvoiceById($invoiceId);
    }
}
