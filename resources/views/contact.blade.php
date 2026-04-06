@extends('frontend.layout')

@section('content')
<section class="py-24 bg-gray-50 flex items-center min-h-[80vh]">
    <div class="max-w-7xl mx-auto px-4 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-start">
            <!-- Left Info -->
            <div class="px-4">
                <div class="inline-flex items-center space-x-3 mb-8 bg-krishna-light px-6 py-2 rounded-full border border-green-100 shadow-sm shadow-green-900/5">
                    <span class="w-2 h-2 bg-krishna-green rounded-full animate-pulse"></span>
                    <span class="text-[10px] font-black text-krishna-green uppercase tracking-[0.2em] leading-none mt-0.5">Let's Connect</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-black text-gray-900 mb-10 leading-tight">Got a wellness inquiry? We're here to help.</h1>
                <p class="text-xl text-gray-500 mb-16 max-w-lg leading-relaxed">Our nutritionist-led team is ready to answer your health mix questions and order queries.</p>
                
                <div class="space-y-12">
                    <div class="flex items-start group">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center mr-6 border border-gray-100 group-hover:bg-krishna-green group-hover:text-white transition duration-500 shadow-xl shadow-green-900/5">📍</div>
                        <div>
                             <h4 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-2">Corporate Office</h4>
                             <p class="text-lg font-bold text-gray-800">42, Wellness Plaza, Smart City IT Corridor,<br>Kochi, Kerala 682030</p>
                        </div>
                    </div>
                    <div class="flex items-start group">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center mr-6 border border-gray-100 group-hover:bg-krishna-green group-hover:text-white transition duration-500 shadow-xl shadow-green-900/5">📞</div>
                        <div>
                             <h4 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-2">Contact Center</h4>
                             <p class="text-lg font-bold text-gray-800">+91 98765 43210 (Support)</p>
                             <p class="text-lg font-bold text-gray-800">+91 484 212 3456 (Corporate)</p>
                        </div>
                    </div>
                    <div class="flex items-start group">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center mr-6 border border-gray-100 group-hover:bg-krishna-green group-hover:text-white transition duration-500 shadow-xl shadow-green-900/5">✉️</div>
                        <div>
                             <h4 class="text-sm font-black text-gray-400 uppercase tracking-widest mb-2">Electronic Mail</h4>
                             <p class="text-lg font-bold text-gray-800">wellness@krishnahealth.com</p>
                             <p class="text-lg font-bold text-gray-800">orders@krishnahealth.com</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Form -->
            <div class="bg-white p-12 lg:p-16 rounded-[40px] border border-gray-100 shadow-2xl shadow-green-900/5">
                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Full Identity</label>
                            <input type="text" name="name" required placeholder="John Doe" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Email Address</label>
                            <input type="email" name="email" required placeholder="john@example.com" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                         <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Phone Protocol</label>
                            <input type="text" name="phone" placeholder="+91 98XXX XXXXX" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Inquiry Category</label>
                            <select name="subject" class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold appearance-none">
                                <option value="Product Details">Product Ingredients</option>
                                <option value="Bulk Order">Wholesale / Bulk Orders</option>
                                <option value="Shipping Status">Order Delivery Status</option>
                                <option value="Partnerships">Strategic Partnership</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2 mb-12">
                         <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Inquiry / Message</label>
                         <textarea name="message" required rows="5" placeholder="Share your message with us..." class="w-full bg-gray-50 border-gray-100 rounded-2xl p-4 focus:ring-2 focus:ring-krishna-green focus:border-krishna-green transition border font-bold"></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-krishna-green text-white py-5 rounded-2xl font-black text-xl hover:bg-green-800 transition shadow-2xl shadow-green-900/10 flex items-center justify-center group">
                        <span class="mr-3">Deliver Message</span>
                        <svg class="w-6 h-6 group-hover:translate-x-2 transition duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                    <p class="text-[10px] text-center mt-8 text-gray-400 uppercase font-bold tracking-[0.2em] opacity-50">Typical response time: 3-4 Business Hours</p>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
