<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|integer',
            'gateway' => 'required|string|in:vnpay,momo,zalopay',
        ]);

        $order = Order::findOrFail($data['order_id']);

        // Security check: ensure the order belongs to the user making the request
        // This uses the `customer_email` as the link, assuming guest checkouts are common.
        if ($order->customer_email !== Auth::user()->email) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $url = match ($data['gateway']) {
            'vnpay' => $this->createVnpayUrl($order, $request),
            'momo' => $this->createMomoUrl($order, $request), // Stub
            'zalopay' => $this->createZalopayUrl($order, $request), // Stub
            default => null,
        };

        if (!$url) {
            return response()->json(['message' => 'Gateway not supported or configured.'], 400);
        }

        return response()->json(['payment_url' => $url]);
    }

    private function createVnpayUrl(Order $order, Request $request): ?string
    {
        $cfg = config('payments.vnpay');
        $tmnCode = $cfg['tmn_code'];
        $secret = $cfg['hash_secret'];
        if (!$tmnCode || !$secret) return null;

        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = url('/order/success/' . $order->id);

        $vnp_TxnRef = $order->order_number;
        $vnp_OrderInfo = "Thanh toan don hang {$order->order_number}";
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = (int)round($order->grand_total) * 100; // VNPay requires amount in cents
        $vnp_Locale = 'vn';
        $vnp_IpAddr = $request->ip();
        $vnp_ExpireDate = now()->addMinutes(15)->format('YmdHis');

        $inputData = [
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $tmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => now()->format('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
            "vnp_ExpireDate" => $vnp_ExpireDate,
        ];

        ksort($inputData);
        $query = http_build_query($inputData);
        $vnp_SecureHash = hash_hmac('sha512', $query, $secret);

        return $vnp_Url . '?' . $query . '&vnp_SecureHash=' . $vnp_SecureHash;
    }

    private function createMomoUrl(Order $order, Request $request): ?string
    {
        $cfg = config('payments.momo');
        $partnerCode = $cfg['partner_code'];
        $accessKey = $cfg['access_key'];
        $secretKey = $cfg['secret_key'];
        if (!$partnerCode || !$accessKey || !$secretKey) return null;

        $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
        $redirectUrl = url('/order/success/' . $order->id);
        $ipnUrl = url('/api/payments/webhook/momo');
        $orderId = $order->order_number;
        $requestId = uniqid();
        $amount = (string)round($order->grand_total);
        $orderInfo = "Thanh toan don hang {$order->order_number}";
        $requestType = "captureWallet";
        $extraData = ""; // Can be used to pass extra info

        $rawData = "accessKey={$accessKey}&amount={$amount}&extraData={$extraData}&ipnUrl={$ipnUrl}&orderId={$orderId}&orderInfo={$orderInfo}&partnerCode={$partnerCode}&redirectUrl={$redirectUrl}&requestId={$requestId}&requestType={$requestType}";
        $signature = hash_hmac("sha256", $rawData, $secretKey);

        $data = [
            'partnerCode' => $partnerCode,
            'accessKey' => $accessKey,
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'requestType' => $requestType,
            'extraData' => $extraData,
            'signature' => $signature,
            'lang' => 'vi',
        ];

        $client = new \GuzzleHttp\Client();
        try {
            $response = $client->post($endpoint, ['json' => $data]);
            $body = json_decode($response->getBody()->getContents(), true);
            return $body['payUrl'] ?? null;
        } catch (\Exception $e) {
            \Log::error('Momo create payment failed: ' . $e->getMessage());
            return null;
        }
    }

    private function createZalopayUrl(Order $order, Request $request): ?string
    {
        $cfg = config('payments.zalopay');
        $appId = $cfg['app_id'];
        $key1 = $cfg['key1'];
        if (!$appId || !$key1) return null;

        $endpoint = "https://sb-openapi.zalopay.vn/v2/create";
        $appTransId = date("ymd") . "_" . $order->order_number;
        $embedData = json_encode(['redirecturl' => url('/order/success/' . $order->id)]);
        $items = json_encode([]); // Can be detailed item list
        $amount = (string)round($order->grand_total);
        $orderInfo = "Thanh toan don hang {$order->order_number}";

        $data = [
            "app_id" => $appId,
            "app_trans_id" => $appTransId,
            "app_user" => "user123", // The user's ID
            "app_time" => round(microtime(true) * 1000),
            "amount" => $amount,
            "item" => $items,
            "description" => $orderInfo,
            "embed_data" => $embedData,
            "bank_code" => "",
            "callback_url" => url('/api/payments/webhook/zalopay'),
        ];

        $macData = $data['app_id'] . "|" . $data['app_trans_id'] . "|" . $data['app_user'] . "|" . $data['amount'] . "|" . $data['app_time'] . "|" . $data['embed_data'] . "|" . $data['item'];
        $data['mac'] = hash_hmac('sha256', $macData, $key1);

        $client = new \GuzzleHttp\Client();
        try {
            $response = $client->post($endpoint, ['form_params' => $data]);
            $body = json_decode($response->getBody()->getContents(), true);
            return $body['order_url'] ?? null;
        } catch (\Exception $e) {
            \Log::error('ZaloPay create payment failed: ' . $e->getMessage());
            return null;
        }
    }
}
