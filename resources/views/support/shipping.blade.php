@extends('frontend.layout')

@section('content')
<section class="py-24 bg-krishna-light min-h-[60vh]">
    <div class="max-w-4xl mx-auto px-4 bg-white p-12 rounded-[40px] shadow-sm border border-gray-100">
        <h1 class="text-4xl font-black text-gray-900 mb-8 tracking-tight">Shipping Policy</h1>
        
        <div class="prose prose-green max-w-none space-y-6 text-gray-600 leading-relaxed font-medium">
            <p>We take pride in our rapid dispatch process to ensure your health blend arrives fresh and on time. All orders are processed within 24 to 48 hours of successful payment confirmation.</p>
            
            <div>
                <h3 class="text-lg font-bold text-krishna-green mb-3">Estimated Delivery Timelines</h3>
                <ul class="list-disc pl-6 space-y-2">
                    <li>Major Cities: 2-4 business days</li>
                    <li>State Capitals: 3-5 business days</li>
                    <li>Rest of India: 5-7 business days</li>
                </ul>
            </div>
            
            <div>
                <h3 class="text-lg font-bold text-krishna-green mb-3">Shipping Partners</h3>
                <p>We partner with India's most reliable courier networks (BlueDart, Delhivery, DTDC) to handle our delicate sprouted health blends with the care they deserve.</p>
            </div>

            <div>
                <h3 class="text-lg font-bold text-krishna-green mb-3">Order Tracking</h3>
                <p>You will receive a tracking ID via SMS and email once your package is dispatched from our wellness center. You can also view the status in your account history.</p>
            </div>
        </div>
    </div>
</section>
@endsection
