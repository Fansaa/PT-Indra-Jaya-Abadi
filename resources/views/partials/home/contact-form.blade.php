<form id="contact-form" class="bg-white rounded-lg p-6 space-y-4">
    @csrf
    <input name="name" placeholder="{{ __('messages.form.name') }}" class="w-full bg-surface rounded px-4 py-3 text-sm" required>
    <input name="phone" placeholder="{{ __('messages.form.phone') }}" class="w-full bg-surface rounded px-4 py-3 text-sm">
    <input name="email" type="email" placeholder="{{ __('messages.form.email') }}" class="w-full bg-surface rounded px-4 py-3 text-sm" required>
    <textarea name="message" placeholder="{{ __('messages.form.message') }}" rows="4" class="w-full bg-surface rounded px-4 py-3 text-sm" required></textarea>
    <button type="submit" class="w-full bg-primary text-black font-bold py-3 rounded">{{ __('messages.form.submit') }}</button>
    <p id="contact-status" class="text-sm hidden"></p>
</form>
