<?php

namespace App\Services;

use App\Services\Irfan;
use Carbon\Carbon;
use App\Models\Cases;
use App\Models\Email;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportEmail
{
    public function importEmail($folders = [], $emailSetting)
    {
        $attachmentData = [];
        $data = [];
        $array = [];
        foreach ($folders as $folder) {
            if ($folder->name === 'Archive') {
                $folderName = 'archive';
            }
            if ($folder->name === 'Drafts') {
                $folderName = 'drafts';
            }
            if ($folder->name === 'INBOX') {
                $folderName = 'inbox';
            }
            if ($folder->name === 'inbox') {
                $folderName = 'inbox';
            }
            if ($folder->name === 'Inbox') {
                $folderName = 'inbox';
            }
            if ($folder->name === 'Junk') {
                $folderName = 'junk';
            }
            if ($folder->name === 'Junk Email') {
                $folderName = 'junk';
            }
            if ($folder->name === 'Sent') {
                $folderName = 'sent';
            }
            if ($folder->name === 'Sent Items') {
                $folderName = 'sent';
            }
            if ($folder->name === 'Sent Messages') {
                $folderName = 'sent';
            }
            if ($folder->name === 'Trash') {
                $folderName = 'trash';
            }

            $lastTime = Email::where('email_account_id', $emailSetting->email_account_id)->where('folder', $folderName)->orderBy('date', 'desc')->first();
            $emailFetchs = null;
            $emailFetchs = $folder->query()->since($lastTime ? $lastTime->date : Carbon::now()->subDay())->setFetchOrder("desc")->get();

            if (!$emailFetchs->isEmpty() && count($emailFetchs) > 0) {
                foreach ($emailFetchs as $message) {

                    if ($message->uid) {

                        $token = $message->getUid() . '/' . $folderName . '/' . $message->getDate();
                        $parts = explode('/', $token);
                        $check = $message->getUid($parts[0]);
                        $check1 = $message->getDate($parts[2]);
//                        dd($check1);
//                        $msg = $message->hasHTMLBody() ? $message->getHTMLBody() : preg_replace('/\r\n/', '<br>', $message->getTextBody());
//                        $emailBody = str_replace("cid:", "/storage/images/", $msg);
                        $msg = $message->getHTMLBody();
                        if(Str::contains($msg,'div {border:0 !important;display: block !important;outline: none !important;}')){
                            $msg = Str::replace('div {border:0 !important;display: block !important;outline: none !important;}','div{}', $msg);
                        }
//                        dd($message->getTo(), $message->to->first()->mail, $message->from->first()->mail);
                        if($message->getsubject() == 'Tgh'){
                            dd($message);
                        }
                        if ($message->getUid()) {


                            $token = $message->getUid() . '/' . $folderName . '/' . $message->getDate();
                            $parts = explode('/', $token);
                            $check = $message->getUid($parts[0]);
                            $check1 = $message->getDate($parts[2]);
//                        dd($check1);
//                        $msg = $message->hasHTMLBody() ? $message->getHTMLBody() : preg_replace('/\r\n/', '<br>', $message->getTextBody());
//                        $emailBody = str_replace("cid:", "/storage/images/", $msg);


                            $body = explode('</html>', $message->getHTMLBody());
                            $msg = $body[0] . '</html>';

                            if ($msg) {
                                $msg = str_replace("img", "div", $msg);
                            }
//                            dd($msg, $body);


//                            dd(explode('</html>', $msg)[0] . '</html>');


//                            $emailBody = str_replace("cid:", "/storage/images/", $msg);
                            $isOld = Email::where('email_id', $check)->first();


                            if (!$isOld) {
                                $case = Cases::whereHas('order', function ($query) use ($message) {
                                    $query->where('shipping_email', $message->getFrom() ? $message->from->first()->mail : null)
                                        ->orWhere('shipping_email', $message->getTo() ? $message->to->first()->mail : null);
                                })->where('status', '!=', 'closed')->first();

//
                                $data[] =
                                    [
                                        'email_id' => $check ? $check : null,
                                        'email_account_id' => $emailSetting ? $emailSetting->email_account_id : null,
                                        'company_id' => 1,
                                        'case_id' => $case ? $case->id : null,
                                        'subject' => $message->getsubject() ? utf8_encode(Str::limit($message->getSubject(), 180)) : null,
                                        'body' => utf8_encode($msg),
                                        'from_email' => $message->getFrom() ? utf8_encode($message->from->first()->mail) : null,
                                        'from_name' => $message->getFrom() ? utf8_encode($message->from->first()->personal) : null,
                                        'to_email' => $message->getTo() ? utf8_encode($message->to->first()->mail) : null,
                                        'to_name' => $message->getTo() ? utf8_encode($message->to->first()->personal) : null,
                                        'marked_as_read' => $message->getFlags()->get('seen') == 'seen' ? true : false,
                                        'folder' => $folderName ? $folderName : '',
                                        'previous_folder' => $folder->name ? $folder->name : '',
                                        'date' => $check1 ? $check1 : null
                                    ];
                                if (count($body) > 1) {
                                    $images = explode('Content-Transfer-Encoding: base64', $body[1]);
                                    for ($i = 0; $i < count($images); $i++) {
                                        if ($i == 0)
                                            continue;
                                        $image = explode("--", trim($images[$i]))[0];
                                        $imageName = Str::random(10) . '.' . 'png';
                                        Storage::put('images/' . $imageName, base64_decode($image));

                                        $attachmentData[] =
                                            [
                                                'attachment_id' => null,
                                                'email_id' => $check,
                                                'name' => $imageName ? $imageName : null,
                                                'url' => null,
                                                'content_type' => 'png',
                                                'is_inline' => 1,
                                                'content_id' => $imageName,
                                                'size' => 123,
                                            ];
                                    }
                                }

                                if (!$message->getAttachments()->isEmpty()) {

//                                    dd($message->getAttachments());

                                    foreach ($message->getAttachments() as $attachment) {

                                        $content = $attachment->content ? $attachment->content : '';
                                        $file = $attachment;
                                        $format = $attachment->getExtension();
                                        $path = storage_path('app/public/images/');

//                                    if (($attachment->getAttributes()['id'] && $attachment->getAttributes()['disposition']->get()[0] == 'inline') {
//                                        $attachment->save($path, $attachment->getAttributes()['id']);
//                                    } else {
                                        $attachment->save($path, $attachment->content_id ? $attachment->content_id : $attachment->getName());


                                        $attachmentData[] =
                                            [
                                                'attachment_id' => $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : null,
                                                'email_id' => $check,
                                                'name' => $attachment->content_id ? $attachment->content_id : null,
                                                'url' => '/storage/images/' . $attachment->content_id ? $attachment->content_id : null,
                                                'content_type' => $format,
                                                'is_inline' => $attachment->getAttributes()['disposition'] && $attachment->getAttributes()['disposition']->get()[0] == 'inline',
                                                'content_id' => $attachment->content_id ? $attachment->content_id : $attachment->getName(),
                                                'size' => $attachment->size,
                                            ];
                                    }
                                }

                            }

                        }
                    }
                }
            }

            $emailFetchs = null;
        }
         dd($data);
        return ['data' => $data, 'attachmentData' => $attachmentData];
    }
}
