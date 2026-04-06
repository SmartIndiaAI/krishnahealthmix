@extends('frontend.layout')

@section('content')
<section class="py-24 bg-krishna-light min-h-[60vh]">
    <div class="max-w-4xl mx-auto px-4 bg-white p-12 rounded-[40px] shadow-sm border border-gray-100">
        <h1 class="text-4xl font-black text-gray-900 mb-8 tracking-tight">Return Policy</h1>
        
        <div class="prose prose-green max-w-none space-y-6 text-gray-600 leading-relaxed font-medium">
            <p>At Krishna Health Mix, your wellness and satisfaction are our top priorities. Since our products are perishable food items, we have a specialized return policy in place.</p>
            
            <div class="bg-red-50 p-6 rounded-3xl border border-red-100">
                <h3 class="text-lg font-bold text-red-600 mb-3">Damaged or Incorrect Items</h3>
                <p class="text-red-800/80">If you receive an item that is damaged, leaked, or incorrect, please reach out to our team within 48 hours of receipt. We will provide a 100% free replacement or refund.</p>
            </div>
            
            <div>
                <h3 class="text-lg font-bold text-krishna-green mb-3">How to Initiate a Claim</h3>
                <ol class="list-decimal pl-6 space-y-2">
                    <li>Send a photograph of the damaged package/item.</li>
                    <li>Forward your original order ID received in your email.</li>
                    <li>Explain the quality issue in brief.</li>
                </ol>
            </div>

            <div>
                <h3 class="text-lg font-bold text-krishna-green mb-3">Timeline</h3>
                <p>All approved refunds are processed within 7 business days and will be credited back to your original payment method (Bank account or UPI wallet).</p>
            </div>
        </div>
    </div>
</section>
@endsection
