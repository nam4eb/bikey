<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    // Generic demo webhook to mark an order as paid using order_number or id
    public function vietqr(Request $request)
    {
        $orderNumber = $request->input('order_number');
        $status = $request->input('status'); // expect 'paid'
        if (!$orderNumber || $status !== 'paid') {
            return response()->json(['ok' => false], 400);
        }
        return $this->markPaid($orderNumber, 'vietqr');
    }

    public function vnpay(Request $request)
    {
        $params = $request->all();
        $secure = $params['vnp_SecureHash'] ?? null;
        unset($params['vnp_SecureHash']);
        ksort($params);
        $query = urldecode(http_build_query($params));
        $secret = config('payments.vnpay.hash_secret');
        if (!$secret) return response()->json(['ok' => false, 'msg' => 'missing secret'], 400);
        // VNPay official: HMAC SHA512 of the query string with secret
        $calc = hash_hmac('sha512', $query, $secret);
        if (strtolower($calc) !== strtolower((string)$secure)) {
            return response()->json(['ok' => false, 'msg' => 'invalid signature'], 400);
        }
        // Success when vnp_ResponseCode == '00'
        if (($params['vnp_ResponseCode'] ?? null) !== '00') {
            return response()->json(['ok' => false, 'msg' => 'not success'], 200);
        }
        $orderNumber = $params['vnp_TxnRef'] ?? null;
        return $this->markPaid($orderNumber, 'vnpay');
    }

    public function momo(Request $request)
    {
        $params = $request->all();
        $sig = $params['signature'] ?? null;
        unset($params['signature']);
        ksort($params);
        $raw = urldecode(http_build_query($params));
        $secret = config('payments.momo.secret_key');
        if (!$secret) return response()->json(['ok' => false, 'msg' => 'missing secret'], 400);
        $calc = hash_hmac('sha256', $raw, $secret);
        if (strtolower($calc) !== strtolower((string)$sig)) {
            return response()->json(['ok' => false, 'msg' => 'invalid signature'], 400);
        }
        // resultCode 0 = success
        if ((int)($params['resultCode'] ?? -1) !== 0) {
            return response()->json(['ok' => false, 'msg' => 'not success'], 200);
        }
        $orderNumber = $params['orderId'] ?? $params['order_id'] ?? null;
        return $this->markPaid($orderNumber, 'momo');
    }

    public function zalopay(Request $request)
    {
        // ZaloPay typically posts 'data' and 'mac' where mac = HMAC_SHA256(data, key1)
        $data = $request->input('data');
        $mac = $request->input('mac');
        $key1 = config('payments.zalopay.key1');
        if (!$data || !$mac || !$key1) {
            return response()->json(['ok' => false, 'msg' => 'missing fields'], 400);
        }
        $calc = hash_hmac('sha256', $data, $key1);
        if (strtolower($calc) !== strtolower($mac)) {
            return response()->json(['ok' => false, 'msg' => 'invalid signature'], 400);
        }
        $payload = json_decode($data, true);
        // ZaloPay success when 'return_code' == 1 (depending on flow). Accept 1.
        if ((int)($payload['return_code'] ?? 0) !== 1) {
            return response()->json(['ok' => false, 'msg' => 'not success'], 200);
        }
        $orderNumber = $payload['app_trans_id'] ?? null;
        return $this->markPaid($orderNumber, 'zalopay');
    }

    protected function markPaid(?string $orderNumber, string $gateway = 'unknown')
    {
        if (!$orderNumber) return response()->json(['ok' => false, 'msg' => 'missing order'], 400);
        $order = Order::where('order_number', $orderNumber)->first();
        if (!$order) return response()->json(['ok' => false, 'msg' => 'order not found'], 404);

        if ($order->payment_status !== 'paid') {
            $order->update(['payment_status' => 'paid']);
            $order->addHistory('paid_webhook', ['gateway' => $gateway], 'webhook');
        }

        return ['ok' => true];
    }
}

