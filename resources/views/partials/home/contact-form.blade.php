<form id="contact-form" class="bg-white rounded-2xl p-8 space-y-5 shadow-sm">
    @csrf
    <input name="name" placeholder="{{ __('messages.form.name') }}" class="w-full bg-surface rounded-lg px-5 py-4 text-sm" required>
    <input name="phone" placeholder="{{ __('messages.form.phone') }}" class="w-full bg-surface rounded-lg px-5 py-4 text-sm">
    <input name="email" type="email" placeholder="{{ __('messages.form.email') }}" class="w-full bg-surface rounded-lg px-5 py-4 text-sm" required>
    <textarea name="message" placeholder="{{ __('messages.form.message') }}" rows="6" class="w-full bg-surface rounded-lg px-5 py-4 text-sm" required></textarea>
    <button type="submit" class="w-full bg-primary text-black font-bold py-4 rounded-lg text-base">{{ __('messages.form.submit') }}</button>
    <p id="contact-status" class="text-sm hidden"></p>
</form>
