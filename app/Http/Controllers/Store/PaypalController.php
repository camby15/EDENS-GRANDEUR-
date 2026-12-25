<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Http\Request;
use App\Models\Store\Cart;
use App\Models\Catalog\Product;

class PaypalController extends Controller
{
    public function payment()
    {
        $cart = Cart::where('user_id', auth()->user()->id)->where('order_id', null)->get();

        $items = [];
        $total = 0;

        foreach ($cart as $item) {
            $product = Product::find($item->product_id);
            $items[] = [
                'name' => $product ? $product->title : 'Product',
                'quantity' => (string) $item->quantity,
                'unit_amount' => [
                    'currency_code' => config('paypal.currency', 'USD'),
                    'value' => number_format((float) $item->price, 2, '.', ''),
                ],
            ];
            $total += $item->price * $item->quantity;
        }

        if (session('coupon')) {
            $total -= session('coupon')['value'];
        }

        $total = max($total, 0);
        $invoiceId = 'ORD-'.strtoupper(uniqid());

        $provider = new PayPalClient;
        $provider->getAccessToken();

        $order = $provider->createOrder([
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'reference_id' => $invoiceId,
                    'description' => "Order #{$invoiceId} Invoice",
                    'amount' => [
                        'currency_code' => config('paypal.currency', 'USD'),
                        'value' => number_format((float) $total, 2, '.', ''),
                    ],
                ],
            ],
            'application_context' => [
                'return_url' => route('payment.success'),
                'cancel_url' => route('payment.cancel'),
            ],
        ]);

        if (! empty($order['id'])) {
            session(['paypal_order_id' => $order['id']]);
            Cart::where('user_id', auth()->user()->id)->where('order_id', null)->update(['order_id' => session()->get('id')]);

            foreach ($order['links'] ?? [] as $link) {
                if (($link['rel'] ?? '') === 'approve' || ($link['rel'] ?? '') === 'payer-action') {
                    return redirect($link['href']);
                }
            }
        }

        request()->session()->flash('error', 'Unable to start PayPal checkout. Please try again.');
        return redirect()->route('checkout');
    }

    public function cancel()
    {
        request()->session()->flash('error', 'Your PayPal payment was canceled.');
        return redirect()->route('checkout');
    }

    public function success(Request $request)
    {
        $provider = new PayPalClient;
        $provider->getAccessToken();

        $orderId = $request->token ?: session('paypal_order_id');
        $capture = $provider->capturePaymentOrder($orderId);

        if (! empty($capture['status']) && strtoupper($capture['status']) === 'COMPLETED') {
            request()->session()->flash('success', 'You have successfully paid through Paypal! Thank You');
            session()->forget('cart');
            session()->forget('coupon');
            session()->forget('paypal_order_id');
            return redirect()->route('home');
        }

        request()->session()->flash('error', 'Something went wrong please try again!!!');
        return redirect()->back();
    }
}
