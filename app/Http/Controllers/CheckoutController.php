<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Razorpay\Api\Api;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Mail\OrderConfirmation;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if(count($cart) == 0) return redirect()->route('cart.index');
        
        $total = 0;
        foreach($cart as $item) $total += $item['price'] * $item['quantity'];
        
        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required',
        ]);

        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) $total += $item['price'] * $item['quantity'];

        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'status' => 'pending',
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'pincode' => $request->pincode,
        ]);

        foreach($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
            ]);
        }

        $api_key = Setting::getValue('razorpay_key');
        $api_secret = Setting::getValue('razorpay_secret');

        if($api_key && $api_secret) {
            $api = new Api($api_key, $api_secret);
            $razorpayOrder = $api->order->create([
                'receipt'         => (string)$order->id,
                'amount'          => $total * 100, // in paisa
                'currency'        => 'INR'
            ]);
            $order->update(['razorpay_order_id' => $razorpayOrder['id']]);
            return view('checkout.payment', compact('order', 'api_key'));
        }

        return redirect()->back()->with('error', 'Payment gateway not configured.');
    }

    public function callback(Request $request)
    {
        $input = $request->all();
        $api_key = Setting::getValue('razorpay_key');
        $api_secret = Setting::getValue('razorpay_secret');
        $api = new Api($api_key, $api_secret);
        
        try {
            $attributes = [
                'razorpay_order_id' => $input['razorpay_order_id'],
                'razorpay_payment_id' => $input['razorpay_payment_id'],
                'razorpay_signature' => $input['razorpay_signature']
            ];
            $api->utility->verifyPaymentSignature($attributes);

            $order = Order::where('razorpay_order_id', $input['razorpay_order_id'])->first();
            $order->update([
                'payment_status' => 'paid',
                'status' => 'paid', // Initial shipment status is 'paid' (confirmed)
                'razorpay_payment_id' => $input['razorpay_payment_id']
            ]);
            
            session()->forget('cart');

            // Send Confirmation Emails
            try {
                Mail::to($order->email)->send(new OrderConfirmation($order, false));
                Mail::to(Setting::getValue('admin_email'))->send(new OrderConfirmation($order, true));
            } catch(\Exception $e) { /* Log mail error */ }

            return redirect()->route('orders.show', $order->id)->with('success', 'Payment successful and order placed!');
        } catch(\Exception $e) {
            $order = Order::where('razorpay_order_id', $input['razorpay_order_id'] ?? null)->first();
            if($order && $order->payment_status !== 'paid') {
                $order->update(['payment_status' => 'failed', 'status' => 'failed']);
                try {
                    Mail::to($order->email)->send(new OrderConfirmation($order, false, true));
                    Mail::to(Setting::getValue('admin_email'))->send(new OrderConfirmation($order, true, true));
                } catch(\Exception $me) { /* Log mail error */ }
            }
            return redirect()->route('cart.index')->with('error', 'Payment verification failed.');
        }
    }
}
