<?php

require_once __DIR__ . "/../models/ContactMessage.php";

class AdminContactMessageController
{
    public static function viewIndexPage()
    {
        $query = trim(input('query', ''));
        $page = (int) input('page', 1);
        $perPage = 12;


        $messageQuery = ContactMessage::query();

        if ($query !== '') {
            $messageQuery
                ->whereLike('name', $query)
                ->orWhereLike('email', $query)
                ->orWhereLike('message', $query)
                ->orWhereLike('status', $query);
        }

        $pagination = $messageQuery
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage, $page);

        return View::render('pages.admin.contact_message.contact_message_list_page', [
            'messages'   => $pagination->items,
            'pagination' => $pagination,
            'query'      => $query,
            'page'       => $page,
            'perPage'    => $perPage
        ]);
    }


    public static function updateMessage($id)
    {
        $status = input('status', 'new');

        $message = ContactMessage::find($id);

        if ($message === null) {
            session_flash('error', 'No message found');
            return redirect_back();
        }

        $message->status = $status;
        $message->save();

        session_old_clear();
        session_flash('success', 'Message Updated Successfully');

        return redirect_back();
    }


    public static function deleteMessage($id)
    {
        $message = ContactMessage::find($id);

        if (!$message) {
            session_flash('error', 'Message not found');
            return redirect_back();
        }

        $message->delete();

        session_flash('success', 'Message deleted successfully');
        return redirect_back();
    }


    public static function deleteSelectedMessages()
    {
        try {
            $ids = input('ids', []);

            if (empty($ids)) {
                session_flash('error', 'No messages selected for deletion');
                return redirect_back();
            }

            $messages = ContactMessage::query()->whereIn('id', $ids)->get();

            foreach ($messages as $msg) {
                $msg->delete();
            }

            session_flash('success', 'Selected messages deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }


    public static function deleteAllMessages()
    {
        try {
            $messages = ContactMessage::all();

            foreach ($messages as $msg) {
                $msg->delete();
            }

            session_flash('success', 'All messages deleted successfully');
            return redirect_back();
        } catch (Exception $e) {
            return abort(500, $e->getMessage());
        }
    }
}
