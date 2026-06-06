<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactMessageMail;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller {
    public function store(StoreContactRequest $request) {
        $contact = Contact::create($request->validated());
        Mail::to(setting('email', 'indrajayaabadi@yahoo.co.id'))
            ->send(new ContactMessageMail($contact));
        return response()->json(['ok' => true, 'message' => __('messages.form.success')]);
    }
}
