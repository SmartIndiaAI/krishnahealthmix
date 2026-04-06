@extends('frontend.layout')

@section('content')
<section class="py-24 bg-krishna-light min-h-[60vh]">
    <div class="max-w-4xl mx-auto px-4 bg-white p-12 rounded-[40px] shadow-sm border border-gray-100">
        <h1 class="text-4xl font-black text-gray-900 mb-8 tracking-tight">Privacy Policy</h1>
        
        <div class="prose prose-green max-w-none space-y-6 text-gray-600 leading-relaxed font-medium">
            <p>Your privacy is of the utmost importance to us at Krishna Health (krishna-health.ai). This policy outlines how we handle and protect your personal information.</p>
            
            <div>
                <h3 class="text-lg font-bold text-krishna-green mb-3">1. Information Collection</h3>
                <p>We collect essential information required to process and ship your orders, including your Name, Mobile Number, Shipping Address, and Email ID.</p>
            </div>
            
            <div>
                <h3 class="text-lg font-bold text-krishna-green mb-3">2. Payment Security</h3>
                <p>We do NOT store your credit card or bank details. All financial transactions are processed through our secure, RBI-certified payment partner (Razorpay) which uses 128-bit encryption.</p>
            </div>

            <div>
                <h3 class="text-lg font-bold text-krishna-green mb-3">3. Data Sharing</h3>
                <p>We do not sell, rent, or trade your personal data to any third-party marketing agencies. Your data is only shared with our shipping partners for logistics and delivery purposes.</p>
            </div>

            <div>
                <h3 class="text-lg font-bold text-krishna-green mb-3">4. Cookies</h3>
                <p>We use small cookies solely for session management to keep your shopping cart intact while you browse our wellness categories.</p>
            </div>
        </div>
    </div>
</section>
@endsection
