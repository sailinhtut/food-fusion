<?php

require_once __DIR__ . '/../models/ContactMessage.php';

class ContactMessageController
{
    public static function createMessage()
    {
        $name = input('name', '');
        $email = input('email', '');
        $message = input('message', '');

        if (!$name || trim($name) === '') {
            session_flash('error', "Name is required");
            return redirect_back();
        }

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            session_flash('error', "Invalid email");
            return redirect_back();
        }

        if (!$message || trim($message) === '') {
            session_flash('error', "Message is required");
            return redirect_back();
        }

        $contact_message = new ContactMessage();
        $contact_message->name = $name;
        $contact_message->email = $email;
        $contact_message->message = $message;
        $contact_message->status = 'new';
        $contact_message->save();

        return redirect_back();
    }
}
