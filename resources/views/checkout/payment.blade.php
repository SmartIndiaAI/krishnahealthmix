@extends('frontend.layout')

@section('content')
<section class="py-12 md:py-24 bg-gray-50 flex items-center justify-center min-h-[70vh]">
    <div class="max-w-md w-full mx-auto px-4 text-center">
        <div class="bg-white p-12 rounded-[40px] border border-gray-100 shadow-2xl shadow-green-900/10 mb-8">
            <div class="w-20 h-20 bg-krishna-light rounded-2xl flex items-center justify-center mx-auto mb-8 text-3xl">✨</div>
            <h1 class="text-3xl font-black text-gray-900 mb-4">Finalizing Secure Transaction</h1>
            <p class="text-gray-500 font-medium mb-12">Total Commitment: <span class="text-krishna-green font-black">₹{{ $order->total }}</span></p>
            
            <button id="rzp-button1" class="w-full bg-krishna-green text-white py-5 rounded-2xl font-black text-xl hover:bg-green-800 transition shadow-2xl shadow-green-900/10 flex items-center justify-center group">
                <span class="mr-3">Initiate Secure Payment</span>
                <svg class="w-6 h-6 group-hover:translate-x-2 transition duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </button>
        </div>
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest opacity-50">Powered by Razorpay Secure Identity Systems</p>
    </div>
</section>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ $api_key }}",
        "amount": "{{ $order->total * 100 }}",
        "currency": "INR",
        "name": "Krishna Health Mix",
        "description": "Premium Ancient Blend Investment",
        "image": "{{ asset('images/logo.png') }}",
        "order_id": "{{ $order->razorpay_order_id }}",
        "handler": function (response){
            window.location.href = "{{ route('checkout.callback') }}?razorpay_payment_id=" + response.razorpay_payment_id + "&razorpay_order_id=" + response.razorpay_order_id + "&razorpay_signature=" + response.razorpay_signature;
        },
        "prefill": {
            "name": "{{ $order->name }}",
            "email": "{{ $order->email }}",
            "contact": "{{ $order->phone }}"
        },
        "theme": {
            "color": "#154c2a"
        }
    };
    var rzp1 = new Razorpay(options);
    document.getElementById('rzp-button1').onclick = function(e){
        rzp1.open();
        e.preventDefault();
    }
    // Auto-open on load
    window.onload = function() {
        rzp1.open();
    };
</script>
@endsection
