<footer class="bg-navy-dark text-white/70 mt-0">
    <div class="max-w-7xl mx-auto px-5 py-20 grid md:grid-cols-3 gap-12">
        <div>
            <div class="text-white font-bold text-lg mb-2">{{ setting('company_name') }}</div>
            <p class="text-sm">{{ setting('tagline') }}</p>
        </div>
        <div class="text-sm space-y-1">
            <div>{{ setting('address') }}</div>
            <div>{{ setting('phone') }}</div>
            <div>{{ setting('email') }}</div>
        </div>
        <div class="flex md:justify-end gap-3 items-start">
            <span class="w-8 h-8 bg-navy rounded"></span>
            <span class="w-8 h-8 bg-navy rounded"></span>
        </div>
    </div>
    <div class="border-t border-white/10 text-center text-sm py-6">
        © {{ date('Y') }} {{ setting('company_name') }}. All rights reserved.
    </div>
</footer>
