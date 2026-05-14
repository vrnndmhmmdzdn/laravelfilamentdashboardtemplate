<?php

namespace Modules\Xendit\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Xendit\Services\XenditService;
use Illuminate\Support\Facades\Log;

class XenditController extends Controller
{
    protected $xenditService;

    public function __construct(XenditService $xenditService)
    {
        $this->xenditService = $xenditService;
    }

    /**
     * Handle callback dari Xendit
     */
    public function callback(Request $request)
    {
        try {
            $callback = $request->all();

            Log::info('Xendit Callback Received', $callback);

            // Verify callback token
            $callbackToken = $request->header('X-CALLBACK-TOKEN');

            if (!$this->xenditService->isValidCallbackToken($callbackToken)) {
                Log::warning('Invalid Xendit callback token');

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid callback token',
                ], 401);
            }

            $transaction = $this->xenditService->handleCallback($callback);

            if ($transaction) {
                // Di sini bisa ditambahkan logic untuk update status order, dll
                // Event bisa di-dispatch untuk di-handle di module lain

                return response()->json([
                    'success' => true,
                    'message' => 'Callback processed successfully',
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'Transaction not found',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Xendit Callback Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle success page
     */
    public function success(Request $request)
    {
        $externalId = $request->get('external_id');

        return view('xendit::success', [
            'external_id' => $externalId,
            'message' => 'Pembayaran Anda telah berhasil',
        ]);
    }

    /**
     * Handle failure page
     */
    public function failure(Request $request)
    {
        $externalId = $request->get('external_id');

        return view('xendit::failure', [
            'external_id' => $externalId,
            'message' => 'Pembayaran gagal atau dibatalkan',
        ]);
    }
}
