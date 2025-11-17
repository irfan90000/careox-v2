<?php

namespace App\Http\Controllers\Admin;

use App\Services\ImapConnect;
use App\Services\ImportEmail;
use Swift_Mailer;
use Carbon\Carbon;
use Inertia\Inertia;
use App\Models\Order;
use App\Models\Email;
use Inertia\Response;
use App\Models\Cases;
use App\Models\EmailCc;
use Swift_SmtpTransport;
use App\Models\Attachment;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\EmailSetting;
use App\Models\EmailAccount;
use App\Services\Traits\Sort;
use App\Jobs\ImportEmailsJob;
use App\Services\Traits\Filter;
use App\Services\Traits\Search;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Support\Carbon as SupportCarbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Webklex\PHPIMAP\ClientManager;

class EmailController extends Controller
{
    use Sort;
    use Filter;
    use Search;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        if ($request->email) {
            if (is_array($request->email)) {
                $emailAccount = EmailAccount::where('id', $request->email['email_account_id'])->first();
            } else {
                $emailAccount = EmailAccount::where('name', $request->email)->first();
            }
//            $email = Str::lower($emailAccount->name);
        } else {

            $email = EmailSetting::Select('username', 'email_account_id')->where('status', 1)->orderBy('username')->first();

            $emailAccount = EmailAccount::where('id', $email->email_account_id)->first();

            $request->type = 'Inbox';
        }
        $emailId = $request->id;
        $this->authorize('viewAny', Email::class);
        $emails = Email::query();
        $emails = $request->get('read') ? $emails->where('marked_as_read', 1) : $emails;
        $emails = $request->get('unread') ? $emails->orWhere('marked_as_read', 0) : $emails;
        $emails = $this->search($emails, [
            'subject',
        ]);

        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $emails = $this->sort($emails, $columns, $request->get('direction'));
        }

        $colors = [
            'default' => '#606003',
            'info@ejogga.com' => '#5BFF33',
            'info@boomtekk.com' => '#33FFDA',
            'info@xstreamgym.com' => '#FF8D33',
            'delivery@ejogga.com' => '#C4FF33',
            'care@xstreamgym.com' => '#606003',
            'info@stockovers.co.uk' => '#876C6C',
            'care@bingbangbosh.com' => '#FF4933',
            'delivery@boomtekk.com' => '#33F0FF',
            'info@bingbangbosh.com' => '#FFCE33',
            'info@xstreamgymuk.com' => '#3393FF',
            'care@xstreamgymuk.com' => '#F597B2',
            'aron.adams@boomtekk.com' => '#524848',
            'delivery@xstreamgym.com' => '#FE2A67',
            'support@bingbangbosh.com' => '#33B8FF',
            'mo.allen@bingbangbosh.com' => '#C433FF',
            'alex.adams@xstreamgym.com' => '#DE2AFE',
            'delivery@stockovers.co.uk' => '#F59797',
            'alex.adams@bingbangbosh.com' => '#3342FF',
            'mariah.ellie@bingbangbosh.com' => '#8333FF',
        ];


        if ($request->get('type') == 'Inbox') {

            $emails = $emails->with('attachments', 'inlineAttachments', 'childEmails.attachments', 'childEmails.emailCcs', 'emailCcs', 'case', 'emailAccount')
                ->where('parent_id', null)
                ->orderBy('date', 'DESC');

            $emails->where('folder', 'inbox')->where('email_account_id', $emailAccount->id);

            $folders = DB::table('emails')->where('email_account_id', $emailAccount->id)
                ->selectRaw('folder, count(*) as emailscount')
                ->groupBy('folder')
                ->get();

            $folders = json_decode($folders, true);

            $count = [];
            foreach ($folders as $folder) {
                $count[$folder['folder']] = $folder['emailscount'];
            }

            $count['inbox'] = $count['inbox'] ?? 0;
            $count['sent'] = $count['sent'] ?? 0;
            $count['trash'] = $count['trash'] ?? 0;
            $count['junk'] = $count['junk'] ?? 0;
            $count['archive'] = $count['archive'] ?? 0;
            $count['drafts'] = $count['drafts'] ?? 0;

//            $count['inbox'] = count($emails->get());
//
//            $count['sent'] = Email::where('folder', 'sent')->where('email_account_id', $emailAccount->id)->count();
//
//            $count['trash'] = Email::where('folder', 'trash')->where('email_account_id', $emailAccount->id)->count();
//            $count['junk'] = Email::where('folder', 'junk')->where('email_account_id', $emailAccount->id)->count();
//            $count['archive'] = Email::where('folder', 'archive')->where('email_account_id', $emailAccount->id)->count();
//            $count['drafts'] = Email::where('folder', 'drafts')->where('email_account_id', $emailAccount->id)->count();

            $emailSettings = EmailSetting::where('status', 1)->orderBy('username')->get();
            $emailSetting = $emailSettings->where('username', $emailAccount->name)->first();
            $params = $request->all();

        } elseif ($request->get('type') == 'Sent') {

            $emails = $emails->with('attachments', 'inlineAttachments', 'childEmails.attachments', 'childEmails.emailCcs', 'emailCcs', 'case', 'emailAccount')
                ->where('parent_id', null)
                ->orderBy('date', 'DESC');

            $emails->where('folder', 'sent')->where('email_account_id', $emailAccount->id);


            $folders = DB::table('emails')->where('email_account_id', $emailAccount->id)
                ->selectRaw('folder, count(*) as emailscount')
                ->groupBy('folder')
                ->get();

            $folders = json_decode($folders, true);

            $count = [];
            foreach ($folders as $folder) {
                $count[$folder['folder']] = $folder['emailscount'];
            }

            $count['inbox'] = $count['inbox'] ?? 0;
            $count['sent'] = $count['sent'] ?? 0;
            $count['trash'] = $count['trash'] ?? 0;
            $count['junk'] = $count['junk'] ?? 0;
            $count['archive'] = $count['archive'] ?? 0;
            $count['drafts'] = $count['drafts'] ?? 0;


//            $count['sent'] = count($emails->get());
//            $count['inbox'] = Email::where('folder', 'inbox')->where('email_account_id', $emailAccount->id)->count();
//            $count['trash'] = Email::where('folder', 'trash')->where('email_account_id', $emailAccount->id)->count();
//            $count['junk'] = Email::where('folder', 'junk')->where('email_account_id', $emailAccount->id)->count();
//            $count['archive'] = Email::where('folder', 'archive')->where('email_account_id', $emailAccount->id)->count();
//            $count['drafts'] = Email::where('folder', 'drafts')->where('email_account_id', $emailAccount->id)->count();

            $emailSettings = EmailSetting::where('status', 1)->orderBy('username')->get();
            $emailSetting = $emailSettings->where('username', $emailAccount->name)->first();
            $params = $request->all();

        } elseif ($request->get('type') == 'drafts') {


            $emails = $emails->with('attachments', 'inlineAttachments', 'childEmails.attachments', 'childEmails.emailCcs', 'emailCcs', 'case', 'emailAccount')
                ->where('parent_id', null)
                ->orderBy('date', 'DESC');

            $emails->where('folder', 'drafts')->where('email_account_id', $emailAccount->id);


            $folders = DB::table('emails')->where('email_account_id', $emailAccount->id)
                ->selectRaw('folder, count(*) as emailscount')
                ->groupBy('folder')
                ->get();

            $folders = json_decode($folders, true);

            $count = [];
            foreach ($folders as $folder) {
                $count[$folder['folder']] = $folder['emailscount'];
            }

            $count['inbox'] = $count['inbox'] ?? 0;
            $count['sent'] = $count['sent'] ?? 0;
            $count['trash'] = $count['trash'] ?? 0;
            $count['junk'] = $count['junk'] ?? 0;
            $count['archive'] = $count['archive'] ?? 0;
            $count['drafts'] = $count['drafts'] ?? 0;


//            $count['drafts'] = count($emails->get());
//
//            $count['inbox'] = Email::where('folder', 'inbox')->where('email_account_id', $emailAccount->id)->count();
//            $count['sent'] = Email::where('folder', 'sent')->where('email_account_id', $emailAccount->id)->count();
//            $count['trash'] = Email::where('folder', 'trash')->where('email_account_id', $emailAccount->id)->count();
//            $count['junk'] = Email::where('folder', 'junk')->where('email_account_id', $emailAccount->id)->count();
//            $count['archive'] = Email::where('folder', 'archive')->where('email_account_id', $emailAccount->id)->count();
//
            $emailSettings = EmailSetting::where('status', 1)->orderBy('username')->get();
            $emailSetting = $emailSettings->where('username', $emailAccount->name)->first();
            $params = $request->all();

        } elseif ($request->get('type') == 'Junk') {

            $emails = $emails->with('attachments', 'inlineAttachments', 'childEmails.attachments', 'childEmails.emailCcs', 'emailCcs', 'case', 'emailAccount')
                ->where('parent_id', null)
                ->orderBy('date', 'DESC');

            $emails->where('folder', 'junk')->where('email_account_id', $emailAccount->id);
            $folders = DB::table('emails')->where('email_account_id', $emailAccount->id)
                ->selectRaw('folder, count(*) as emailscount')
                ->groupBy('folder')
                ->get();

            $folders = json_decode($folders, true);

            $count = [];
            foreach ($folders as $folder) {
                $count[$folder['folder']] = $folder['emailscount'];
            }

            $count['inbox'] = $count['inbox'] ?? 0;
            $count['sent'] = $count['sent'] ?? 0;
            $count['trash'] = $count['trash'] ?? 0;
            $count['junk'] = $count['junk'] ?? 0;
            $count['archive'] = $count['archive'] ?? 0;
            $count['drafts'] = $count['drafts'] ?? 0;


//            $count['drafts'] = count($emails->get());
//
//            $count['inbox'] = Email::where('folder', 'inbox')->where('email_account_id', $emailAccount->id)->count();
//            $count['sent'] = Email::where('folder', 'sent')->where('email_account_id', $emailAccount->id)->count();
//            $count['trash'] = Email::where('folder', 'trash')->where('email_account_id', $emailAccount->id)->count();
//            $count['junk'] = Email::where('folder', 'junk')->where('email_account_id', $emailAccount->id)->count();
//            $count['archive'] = Email::where('folder', 'archive')->where('email_account_id', $emailAccount->id)->count();
//
            $emailSettings = EmailSetting::where('status', 1)->orderBy('username')->get();
            $emailSetting = $emailSettings->where('username', $emailAccount->name)->first();
            $params = $request->all();

        } elseif ($request->get('type') == 'trash') {

            $emails = $emails->with('attachments', 'inlineAttachments', 'childEmails.attachments', 'childEmails.emailCcs', 'emailCcs', 'case', 'emailAccount')
                ->where('parent_id', null)
                ->orderBy('date', 'DESC');

            $emails->where('folder', 'trash')->where('email_account_id', $emailAccount->id);
            $folders = DB::table('emails')->where('email_account_id', $emailAccount->id)
                ->selectRaw('folder, count(*) as emailscount')
                ->groupBy('folder')
                ->get();

            $folders = json_decode($folders, true);

            $count = [];
            foreach ($folders as $folder) {
                $count[$folder['folder']] = $folder['emailscount'];
            }

            $count['inbox'] = $count['inbox'] ?? 0;
            $count['sent'] = $count['sent'] ?? 0;
            $count['trash'] = $count['trash'] ?? 0;
            $count['junk'] = $count['junk'] ?? 0;
            $count['archive'] = $count['archive'] ?? 0;
            $count['drafts'] = $count['drafts'] ?? 0;


//            $count['drafts'] = count($emails->get());
//
//            $count['inbox'] = Email::where('folder', 'inbox')->where('email_account_id', $emailAccount->id)->count();
//            $count['sent'] = Email::where('folder', 'sent')->where('email_account_id', $emailAccount->id)->count();
//            $count['trash'] = Email::where('folder', 'trash')->where('email_account_id', $emailAccount->id)->count();
//            $count['junk'] = Email::where('folder', 'junk')->where('email_account_id', $emailAccount->id)->count();
//            $count['archive'] = Email::where('folder', 'archive')->where('email_account_id', $emailAccount->id)->count();
//
            $emailSettings = EmailSetting::where('status', 1)->orderBy('username')->get();
            $emailSetting = $emailSettings->where('username', $emailAccount->name)->first();
            $params = $request->all();

        } elseif ($request->get('type') == 'archive') {

            $emails = $emails->with('attachments', 'inlineAttachments', 'childEmails.attachments', 'childEmails.emailCcs', 'emailCcs', 'case', 'emailAccount')
                ->where('parent_id', null)
                ->orderBy('date', 'DESC');

            $emails->where('folder', 'archive')->where('email_account_id', $emailAccount->id);
            $folders = DB::table('emails')->where('email_account_id', $emailAccount->id)
                ->selectRaw('folder, count(*) as emailscount')
                ->groupBy('folder')
                ->get();

            $folders = json_decode($folders, true);

            $count = [];
            foreach ($folders as $folder) {
                $count[$folder['folder']] = $folder['emailscount'];
            }

            $count['inbox'] = $count['inbox'] ?? 0;
            $count['sent'] = $count['sent'] ?? 0;
            $count['trash'] = $count['trash'] ?? 0;
            $count['junk'] = $count['junk'] ?? 0;
            $count['archive'] = $count['archive'] ?? 0;
            $count['drafts'] = $count['drafts'] ?? 0;


//            $count['drafts'] = count($emails->get());
//
//            $count['inbox'] = Email::where('folder', 'inbox')->where('email_account_id', $emailAccount->id)->count();
//            $count['sent'] = Email::where('folder', 'sent')->where('email_account_id', $emailAccount->id)->count();
//            $count['trash'] = Email::where('folder', 'trash')->where('email_account_id', $emailAccount->id)->count();
//            $count['junk'] = Email::where('folder', 'junk')->where('email_account_id', $emailAccount->id)->count();
//            $count['archive'] = Email::where('folder', 'archive')->where('email_account_id', $emailAccount->id)->count();
//
            $emailSettings = EmailSetting::where('status', 1)->orderBy('username')->get();
            $emailSetting = $emailSettings->where('username', $emailAccount->name)->first();
            $params = $request->all();

        } else {
            $emails = $emails->with('attachments', 'inlineAttachments', 'childEmails.attachments', 'childEmails.emailCcs', 'emailCcs', 'case', 'emailAccount')
                ->where('parent_id', null)
                ->orderBy('date', 'DESC');

            $emails->where('folder', 'inbox')->where('email_account_id', $emailAccount->id);
            $folders = DB::table('emails')->where('email_account_id', $emailAccount->id)
                ->selectRaw('folder, count(*) as emailscount')
                ->groupBy('folder')
                ->get();

            $folders = json_decode($folders, true);

            $count = [];
            foreach ($folders as $folder) {
                $count[$folder['folder']] = $folder['emailscount'];
            }

            $count['inbox'] = $count['inbox'] ?? 0;
            $count['sent'] = $count['sent'] ?? 0;
            $count['trash'] = $count['trash'] ?? 0;
            $count['junk'] = $count['junk'] ?? 0;
            $count['archive'] = $count['archive'] ?? 0;
            $count['drafts'] = $count['drafts'] ?? 0;


//            $count['drafts'] = count($emails->get());
//
//            $count['inbox'] = Email::where('folder', 'inbox')->where('email_account_id', $emailAccount->id)->count();
//            $count['sent'] = Email::where('folder', 'sent')->where('email_account_id', $emailAccount->id)->count();
//            $count['trash'] = Email::where('folder', 'trash')->where('email_account_id', $emailAccount->id)->count();
//            $count['junk'] = Email::where('folder', 'junk')->where('email_account_id', $emailAccount->id)->count();
//            $count['archive'] = Email::where('folder', 'archive')->where('email_account_id', $emailAccount->id)->count();
//
            $emailSettings = EmailSetting::where('status', 1)->orderBy('username')->get();
            $emailSetting = $emailSettings->where('username', $emailAccount->name)->first();
            $params = $request->all();
        }

        $emails = $emails->paginate();
        if ($request->has('direction') && $request->get('case_id')) {
            $sortedDta = $emails->getCollection()->sortBy(function ($email) {
                if ($email->case) {
                    return $email->case->case_number;
                }
            }, 3, $request->get('direction') == 'desc' ? true : false);
            $sort = [];
            foreach ($sortedDta as $item) {
                $sort[] = $item;
            }
            $emails->setCollection(collect($sort));
        }
//        dd($emails);

//
        return Inertia::render('EmailFatch/Index', [
            'emails' => $emails->withQueryString(),
            'count' => $count,
            'emailSettings' => $emailSettings ? $emailSettings : '',
            'colors' => $colors,
            'type' => $request->type ? $request->type : 'Inbox',
            'activeEmailId' => $emailSetting ? $emailSetting->id : '',
            'activeEmail' => $emailAccount ? $emailAccount->name : '',
            'params' => $params,
        ]);
    }


    public function searchEmailCases(Request $request)
    {
        $orders = Order::where('shipping_email', 'like', '%' . $request->word . '%')->with(['customer', 'orderItems'])->get();
        return response()->json([
            'orders' => $orders
        ]);
    }


    public function fetchSpecificEmail(Request $request)
    {
        $email = Str::lower($request->email);
        $emailId = $request->id;
        $emails = Email::with('attachments', 'inlineAttachments', 'childEmails.attachments', 'childEmails.emailCcs', 'emailCcs', 'case')
            ->where('to_email', $email)
            ->where('parent_id', null)
            ->where('email_account_id', $request->email_account_id)
            ->where('folder', 'inbox')
            ->orderBy('date', 'DESC');

        $emailSettings = EmailSetting::where('status', 1)->orderBy('username')->get();

        $colors = [
            'default' => '#606003',
            'info@ejogga.com' => '#5BFF33',
            'info@boomtekk.com' => '#33FFDA',
            'info@xstreamgym.com' => '#FF8D33',
            'delivery@ejogga.com' => '#C4FF33',
            'care@xstreamgym.com' => '#606003',
            'info@stockovers.co.uk' => '#876C6C',
            'care@bingbangbosh.com' => '#FF4933',
            'delivery@boomtekk.com' => '#33F0FF',
            'info@bingbangbosh.com' => '#FFCE33',
            'info@xstreamgymuk.com' => '#3393FF',
            'care@xstreamgymuk.com' => '#F597B2',
            'aron.adams@boomtekk.com' => '#524848',
            'delivery@xstreamgym.com' => '#FE2A67',
            'support@bingbangbosh.com' => '#33B8FF',
            'mo.allen@bingbangbosh.com' => '#C433FF',
            'alex.adams@xstreamgym.com' => '#DE2AFE',
            'delivery@stockovers.co.uk' => '#F59797',
            'alex.adams@bingbangbosh.com' => '#3342FF',
            'mariah.ellie@bingbangbosh.com' => '#8333FF',
        ];


//        $inboxEmails = Email::where('folder', 'inbox')->where('email_account_id', $request->email_account_id)->get();

        $folders = DB::table('emails')->where('email_account_id', $request->email_account_id)
            ->selectRaw('folder, count(*) as emailscount')
            ->groupBy('folder')
            ->get();
        $folders = json_decode($folders, true);

        $count = [];
        foreach ($folders as $folder) {
            $count[$folder['folder']] = $folder['emailscount'];
        }

        $count['inbox'] = $count['inbox'] ?? 0;
        $count['sent'] = $count['sent'] ?? 0;
        $count['trash'] = $count['trash'] ?? 0;
        $count['junk'] = $count['junk'] ?? 0;
        $count['archive'] = $count['archive'] ?? 0;
        $count['drafts'] = $count['drafts'] ?? 0;


//        $count['inbox'] = count($inboxEmails);
//        $sentEmails = Email::where('folder', 'sent')->where('email_account_id', $request->email_account_id)->get();
//        $count['sent'] = count($sentEmails);
//        $trashEmails = Email::where('folder', 'trash')->where('email_account_id', $request->email_account_id)->get();
//        $count['trash'] = count($trashEmails);
//        $count['junk'] = Email::where('folder', 'junk')->where('email_account_id', $request->email_account_id)->count();
//        $count['archive'] = Email::where('folder', 'archive')->where('email_account_id', $request->email_account_id)->count();
//        $count['drafts'] = Email::where('folder', 'drafts')->where('email_account_id', $request->email_account_id)->count();
        $params = $request->all();

        return Inertia::render('EmailFatch/Index', [
            'emails' => $emails->paginate()->withQueryString(),
            'count' => $count,
            'emailSettings' => $emailSettings,
            'colors' => $colors,
            'activeEmail' => $email,
            'activeEmailId' => $emailId,
            'type' => 'Inbox',
            'params' => $params,
        ]);
    }


    public function sortables(Request $request)
    {
        $sorts = [];
        foreach (['from_name',
                     'from_email',
                     'subject'] as $sort) {
            if ($request->get($sort)) {
                $sorts[] = $sort;
            }
        }
        return $sorts;
    }

    public function composeEmailSend(Request $request)
    {
        $body = nl2br($request->get('body'));
        $data = array(
            'subject' => $request->subject,
            'body' => $request->body,
            'to_email' => $request->to_email,
        );
        $cc = array();
        if ($request->cc !== null) {
            $cc = explode('; ', $request->cc);
            if (substr($cc[sizeOf($cc) - 1], -1) === ';') {
                $cc[sizeOf($cc) - 1] = substr($cc[sizeOf($cc) - 1], 0, -1);
            }
        }

        $email = EmailSetting::where('username', $request->from_email)->first();
        $backup = Mail::getSwiftMailer();
        $transport = new Swift_SmtpTransport($email->smtp_outgoing_server, $email->smtp_outgoing_port, $email->smtp_outgoing_encryption);
        $transport->setUsername($email->username);
        $transport->setPassword($email->password);
        $mailtrap = new Swift_Mailer($transport);
        Mail::setSwiftMailer($mailtrap);
        $view = view('emails.reply', ["body" => $body])->render();

        if ($request->cc !== null) {
            Mail::send('emails.reply', $data, function ($message) use ($email, $data, $request, $cc) {
                $message
                    ->from($email->username)
                    ->to($data['to_email'])
                    ->cc($cc)
                    ->subject($data['subject']);
                if ($request->hasFile('attachments')) {
                    foreach ($request->file('attachments') as $file) {
                        $message->attachData(file_get_contents($file), $file->getClientOriginalName());
                    }
                }
            });
        } else {
            Mail::send('emails.reply', $data, function ($message) use ($email, $data, $request) {
                $message
                    ->from($email->username)
                    ->to($data['to_email'])
                    ->subject($data['subject']);
                if ($request->hasFile('attachments')) {
                    foreach ($request->file('attachments') as $file) {
                        $message->attachData(file_get_contents($file), $file->getClientOriginalName());
                    }
                }
            });
        }

        $savedDateTime = date_format(Carbon::now(), "r");
        $stream = imap_open("{mail.livemail.co.uk/imap/ssl/novalidate-cert}", $email->username, $email->password);
        $boundary = "------=" . md5(uniqid(rand()));
        $header = "From: $email->username\r\n";
        $header .= "To: $request->to_email\r\n";

        if ($request->cc !== null) {
            foreach ($cc as $key => $singleCc) {
                if ($key === 0) {
                    $header .= "Cc: <" . trim($singleCc) . ">";
                } else {
                    $header .= ", <" . trim($singleCc) . ">";
                }
            }
            $header .= "\r\n";
        }

        $header .= "Subject: $request->subject\r\n";
        $header .= "Date: $savedDateTime\r\n";
        $header .= "MIME-Version: 1.0\r\n";
        $header .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n\r\n";
        $header .= "This is a multi-part message in MIME format.\r\n";
        $header .= "--$boundary\r\n";
        $header .= "Content-type:text/html; charset=iso-8859-1\r\n";
        $header .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $header .= $view . "\r\n\r\n";
        $header .= "--$boundary\r\n";
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $header .= "--$boundary" . "\r\n";
                $file_size = filesize($file);
                $handle = fopen($file, "r");
                $content = fread($handle, $file_size);
                fclose($handle);
                $content = chunk_split(base64_encode($content));
                $header .= "Content-Type: application/octet-stream; name=\"" . $file->getClientOriginalName() . "\"\r\n"; // use different content types here
                $header .= "Content-Transfer-Encoding: base64\r\n";
                $header .= "Content-Disposition: attachment; filename=\"" . $file->getClientOriginalName() . "\"\r\n\r\n";
                $header .= $content . "\r\n\r\n";
                $header .= "--$boundary" . "\r\n";
            }
        }

        set_time_limit(10000);
        ini_set('memory_limit', '-1');
        $cm = new ClientManager();
        $client = $cm->make([
            'host' => $email->incoming_server,
            'port' => $email->incoming_port,
            'encryption' => $email->incoming_encryption,
            'username' => $email->username,
            'validate_cert' => true,
            'password' => $email->password,
            'protocol' => $email->protocol,
        ]);
        if ($client) {
            try {
                $client->connect();
            } catch (\Exception $e) {
                $error = \Illuminate\Validation\ValidationException::withMessages([
                    'name' => 'Connection not established due to slow internet or email password incorrect.'
                ]);
                throw $error;
            }
        }

        $client->connect();
        if ($client->getFolder('Sent')) {
            $folder = $client->getFolder('Sent');
            $previousFolder = 'Sent';
            goto b;
        }
        if ($client->getFolder('Sent Items')) {
            $folder = $client->getFolder('Sent Items');
            $previousFolder = 'Sent Items';
            goto b;
        }
        if ($client->getFolder('Sent Messages')) {
            $folder = $client->getFolder('Sent Messages');
            $previousFolder = 'Sent Messages';
            goto b;
        }
        b:
        $sendEmail = imap_append($stream, "{mail.livemail.co.uk/imap/ssl/novalidate-cert}$previousFolder", $header, "\\Seen");
        imap_close($stream);
        Mail::setSwiftMailer($backup);

        if (!$sendEmail) {
            $error = \Illuminate\Validation\ValidationException::withMessages([
                'name' => 'Email not send due to slow internet.'
            ]);
            throw $error;
        }

        $query = $folder->query();
        $emailFetchs = $query->all()->limit(1)->setFetchOrderDesc()->get();
        foreach ($emailFetchs as $message) {
            $emailCreate = Email::create([
                'body' => $message->getHTMLBody(),
                'email_account_id' => $email ? $email->email_account_id : null,
                'company_id' => 1,
                'subject' => $message->getsubject(),
                'email_id' => $message->getUid(),
                'to_email' => $message->getTo() ? utf8_encode($message->to->first()->mail) : null,
                'to_name' => $message->getTo() ? utf8_encode($message->to->first()->personal) : null,
                'parent_id' => $request->email_id,
                'from_name' => $message->getFrom() ? utf8_encode($message->from->first()->personal) : null,
                'from_email' => $message->getFrom() ? utf8_encode($message->from->first()->mail) : null,
                'date' => $message->getDate(),
                'folder' => 'sent',
                'previous_folder' => $previousFolder
            ]);
            if ($message->getAttachments()) {
                foreach ($message->getAttachments() as $attachment) {
                    if ($attachment->size < 1728640) {
                        $content = $attachment->content;
                        $file = $attachment;
                        $format = $attachment->getExtension();
                        $path = storage_path('app/public/images/');
                        $attachment->save($path, $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : $attachment->getName());
                        Attachment::create([
                            'attachment_id' => $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : null,
                            'email_id' => $attachment->getMessage()->getAttributes()['uid'],
                            'name' => $attachment->getAttributes()['id'] ? null : $attachment->getName(),
                            'url' => '/storage/images/' . $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : $attachment->getName(),
                            'content_type' => $format,
                            'is_inline' => $attachment->getAttributes()['disposition'] && $attachment->getAttributes()['disposition']->get()[0] == 'inline',
                            'content_id' => $attachment->getName(),
                            'size' => $attachment->size,
                        ]);
                    }
                }
            }
            if ($message->cc) {
                $ccEmails = $message->cc;
                foreach ($ccEmails->get("values") as $singleCcEmail) {
                    $ccEmailExist = EmailCc::where('address', $singleCcEmail->mail)->first();
                    if (!$ccEmailExist) {
                        $savedCcEmail = EmailCc::create([
                            'name' => $singleCcEmail->mailbox ? $singleCcEmail->mailbox : null,
                            'address' => $singleCcEmail->mail ? $singleCcEmail->mail : null,
                        ]);
                        $savedCcEmail->emailable()->create([
                            'email_id' => $emailCreate->id,
                        ]);
                    } else {
                        $ccEmailExist->emailable()->create([
                            'email_id' => $emailCreate->id,
                        ]);
                    }
                }
            }
        }

        return Redirect::back()->with('success', 'Email send successfully');;
    }

    public function reply(Request $request)
    {
        $this->validate($request, [
            'email_id' => ['required'],
            'subject' => ['required'],
            'body' => ['required'],
            'to_email' => ['required'],
            'from_email' => ['required']
        ]);

        $body = nl2br($request->get('body'));
        $data = array();
        $cc = array();
        if ($request->cc !== null) {
            $cc = explode('; ', $request->cc);
            if (substr($cc[sizeOf($cc) - 1], -1) === ';') {
                $cc[sizeOf($cc) - 1] = substr($cc[sizeOf($cc) - 1], 0, -1);
            }
        }

        $email = EmailSetting::where('username', $request->from_email)->first();
        if ($email) {
            $data = array(
                'subject' => $request->subject,
                'body' => $request->body,
                'to_email' => $request->to_email
            );
        } else {
            $email = EmailSetting::where('username', $request->to_email)->first();
            if ($email) {
                $data = array(
                    'subject' => $request->subject,
                    'body' => $request->body,
                    'to_email' => $request->from_email
                );
            }
        }

        if (!$email) {
            $error = \Illuminate\Validation\ValidationException::withMessages([
                'name' => 'From & To both emails not exist in this system.'
            ]);
            throw $error;
        }

        $backup = Mail::getSwiftMailer();
        $transport = new Swift_SmtpTransport($email->smtp_outgoing_server, $email->smtp_outgoing_port, $email->smtp_outgoing_encryption);
        $transport->setUsername($email->username);
        $transport->setPassword($email->password);
        $mailtrap = new Swift_Mailer($transport);
        Mail::setSwiftMailer($mailtrap);
        $view = view('emails.reply', ["body" => $body])->render();

        if ($request->cc !== null) {
            Mail::send('emails.reply', $data, function ($message) use ($email, $data, $request, $cc) {
                $message
                    ->from($email->username)
                    ->to($data['to_email'])
                    ->cc($cc)
                    ->subject($data['subject']);
                if ($request->hasFile('attachments')) {
                    foreach ($request->file('attachments') as $file) {
                        $message->attachData(file_get_contents($file), $file->getClientOriginalName());
                    }
                }
            });
        } else {
            Mail::send('emails.reply', $data, function ($message) use ($email, $data, $request) {
                $message
                    ->from($email->username)
                    ->to($data['to_email'])
                    ->subject($data['subject']);
                if ($request->hasFile('attachments')) {
                    foreach ($request->file('attachments') as $file) {
                        $message->attachData(file_get_contents($file), $file->getClientOriginalName());
                    }
                }
            });
        }

        $to = $data['to_email'];
        $savedDateTime = date_format(Carbon::now(), "r");
        $stream = imap_open("{mail.livemail.co.uk/imap/ssl/novalidate-cert}", $email->username, $email->password);
        $boundary = "------=" . md5(uniqid(rand()));
        $header = "From: $email->username\r\n";
        $header .= "To: $to\r\n";

        if ($request->cc !== null) {
            foreach ($cc as $key => $singleCc) {
                if ($key === 0) {
                    $header .= "Cc: <" . trim($singleCc) . ">";
                } else {
                    $header .= ", <" . trim($singleCc) . ">";
                }
            }
            $header .= "\r\n";
        }

        $header .= "Subject: $request->subject\r\n";
        $header .= "Date: $savedDateTime\r\n";
        $header .= "MIME-Version: 1.0\r\n";
        $header .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n\r\n";
        $header .= "This is a multi-part message in MIME format.\r\n";
        $header .= "--$boundary\r\n";
        $header .= "Content-type:text/html; charset=iso-8859-1\r\n";
        $header .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $header .= $view . "\r\n\r\n";
        $header .= "--$boundary\r\n";
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $header .= "--$boundary" . "\r\n";
                $file_size = filesize($file);
                $handle = fopen($file, "r");
                $content = fread($handle, $file_size);
                fclose($handle);
                $content = chunk_split(base64_encode($content));
                $header .= "Content-Type: application/octet-stream; name=\"" . $file->getClientOriginalName() . "\"\r\n"; // use different content types here
                $header .= "Content-Transfer-Encoding: base64\r\n";
                $header .= "Content-Disposition: attachment; filename=\"" . $file->getClientOriginalName() . "\"\r\n\r\n";
                $header .= $content . "\r\n\r\n";
                $header .= "--$boundary" . "\r\n";
            }
        }
        set_time_limit(10000);
        ini_set('memory_limit', '-1');
        $cm = new ClientManager();
        $client = $cm->make([
            'host' => $email->incoming_server,
            'port' => $email->incoming_port,
            'encryption' => $email->incoming_encryption,
            'username' => $email->username,
            'validate_cert' => true,
            'password' => $email->password,
            'protocol' => $email->protocol,
        ]);
        // $client = \Webklex\IMAP\Facades\Client::make([
        //     'host' => $email->incoming_server,
        //     'port' => $email->incoming_port,
        //     'encryption' => $email->incoming_encryption,
        //     'username' => $email->username,
        //     'validate_cert' => true,
        //     'password' => $email->password,
        //     'protocol' => $email->protocol,
        // ]);
        if ($client) {
            try {
                $client->connect();
            } catch (\Exception $e) {
                $error = \Illuminate\Validation\ValidationException::withMessages([
                    'name' => 'Connection not established due to slow internet or email password incorrect.'
                ]);
                throw $error;
            }
        }

        if ($client->getFolder('Sent')) {
            $folder = $client->getFolder('Sent');
            $previousFolder = 'Sent';
            goto b;
        }
        if ($client->getFolder('Sent Items')) {
            $folder = $client->getFolder('Sent Items');
            $previousFolder = 'Sent Items';
            goto b;
        }
        if ($client->getFolder('Sent Messages')) {
            $folder = $client->getFolder('Sent Messages');
            $previousFolder = 'Sent Messages';
            goto b;
        }

        b:
        $sendEmail = imap_append($stream, "{mail.livemail.co.uk/imap/ssl/novalidate-cert}$previousFolder", $header, "\\Seen");
        imap_close($stream);
        Mail::setSwiftMailer($backup);

        if (!$sendEmail) {
            $error = \Illuminate\Validation\ValidationException::withMessages([
                'name' => 'Email not send due to slow internet.'
            ]);
            throw $error;
        }

        $query = $folder->query();
        $emailFetchs = $query->all()->limit(1)->setFetchOrderDesc()->get();
        foreach ($emailFetchs as $message) {
            $savedReplyEmail = Email::create([
                'body' => $message->getHTMLBody(),
                'email_account_id' => $email ? $email->email_account_id : null,
                'company_id' => 1,
                'subject' => $message->getsubject(),
                'email_id' => $message->getUid(),
                'to_email' => $message->getTo() ? utf8_encode($message->to->first()->mail) : null,
                'to_name' => $message->getTo() ? utf8_encode($message->to->first()->personal) : null,
                'parent_id' => $request->email_id,
                'from_name' => $message->getFrom() ? utf8_encode($message->from->first()->personal) : null,
                'from_email' => $message->getFrom() ? utf8_encode($message->from->first()->mail) : null,
                'date' => $message->getDate(),
                'folder' => 'sent',
                'previous_folder' => $previousFolder
            ]);
            if ($message->getAttachments()) {
                foreach ($message->getAttachments() as $attachment) {
                    if ($attachment->size < 1728640) {
                        $content = $attachment->content;
                        $file = $attachment;
                        $format = $attachment->getExtension();
                        $path = storage_path('app/public/images/');
                        $attachment->save($path, $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : $attachment->getName());
                        Attachment::create([
                            'attachment_id' => $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : null,
                            'email_id' => $attachment->getMessage()->getAttributes()['uid'],
                            'name' => $attachment->getAttributes()['id'] ? null : $attachment->getName(),
                            'url' => '/storage/images/' . $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : $attachment->getName(),
                            'content_type' => $format,
                            'is_inline' => $attachment->getAttributes()['disposition'] && $attachment->getAttributes()['disposition']->get()[0] == 'inline',
                            'content_id' => $attachment->getName(),
                            'size' => $attachment->size,
                        ]);
                    }
                }
            }
            if ($message->cc) {
                $ccEmails = $message->cc;
                foreach ($ccEmails->get("values") as $singleCcEmail) {
                    $ccEmailExist = EmailCc::where('address', $singleCcEmail->mail)->first();
                    if (!$ccEmailExist) {
                        $savedCcEmail = EmailCc::create([
                            'name' => $singleCcEmail->mailbox ? $singleCcEmail->mailbox : null,
                            'address' => $singleCcEmail->mail ? $singleCcEmail->mail : null,
                        ]);
                        $savedCcEmail->emailable()->create([
                            'email_id' => $savedReplyEmail->id,
                        ]);
                    } else {
                        $ccEmailExist->emailable()->create([
                            'email_id' => $savedReplyEmail->id,
                        ]);
                    }
                }
            }
        }

        return Redirect::back()->with('success', 'Reply send successfully');;
    }


    public function status(Request $request)
    {
        $email = Email::find($request->get("email_id"));
        $email->update(['marked_as_read' => 1]);
        $emails = Email::with('attachments', 'inlineAttachments')->where('folder', 'INBOX')
            ->where('parent_id', null)
            ->with('childEmails.attachments')
            ->orderBy('email_id', 'DESC')->paginate(10);
        return response()->json($emails, 200);
    }

    public function emailMark(Request $request)
    {
        $email = Email::find($request->get("email_id"));
        $email->update(['marked_as_read' => 0]);

        $emails = Email::with('attachments', 'inlineAttachments')->where('folder', 'INBOX')
            ->where('parent_id', null)
            ->with('childEmails.attachments')
            ->orderBy('email_id', 'DESC')->paginate(10);
        return response()->json($emails, 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function create(Request $request)
    {

        set_time_limit(500);
        /** @var \Webklex\PHPIMAP\Client $client */

        if ($request->get('email') != null) {
            $emailSettings = EmailSetting::where('status', 1)->where('username', $request->get('email'))->orderBy('username')->get();
        } else {
            $emailSettings = EmailSetting::where('status', 1)->limit(1)->get();
        }

        foreach ($emailSettings as $emailSetting) {
            $results = $this->fetchEmail($emailSetting);
        }

        if ($request->has('email')) {
            if ($request->has('case_id')) {
                return Redirect::route('cases.show', $request->case_id);
            } else {
                return Redirect::back();
            }
        } else {
            return redirect(route('fetch-email.index'))->with('success', 'Product title created successfully');
        }
    }

    public function changeFolder($id, $moveTofolder)
    {
        $email = Email::with('attachments')->where('id', $id)->first();
        $emailSetting = EmailSetting::where('email_account_id', $email->email_account_id)->first();
        set_time_limit(10000);
        ini_set('memory_limit', '-1');
        $cm = new ClientManager();
        $client = $cm->make([
            'host' => $emailSetting->incoming_server,
            'port' => $emailSetting->incoming_port,
            'encryption' => $emailSetting->incoming_encryption,
            'username' => $emailSetting->username,
            'validate_cert' => true,
            'password' => $emailSetting->password,
            'protocol' => $emailSetting->protocol,
        ]);
        if ($client) {
            try {
                $client->connect();
            } catch (\Exception $e) {
                $error = \Illuminate\Validation\ValidationException::withMessages([
                    'name' => 'Connection not established due to slow internet or email password incorrect.'
                ]);
                throw $error;
            }
        }

        $folder = $client->getFolder($email->previous_folder);
        $message = $folder->query()->getMessageByUid($email->email_id);

        if ($moveTofolder === 'archive') {
            $moveMessage = $message->move('Archive');
            $previousFolder = 'Archive';
        }
        if ($moveTofolder === 'inbox') {
            $moveMessage = $message->move('INBOX');
            $previousFolder = 'INBOX';
        }
        if ($moveTofolder === 'sent') {
            if ($client->getFolder('Sent')) {
                $moveMessage = $message->move('Sent');
                $previousFolder = 'Sent';
                goto b;
            }
            if ($client->getFolder('Sent Items')) {
                $moveMessage = $message->move('Sent Items');
                $previousFolder = 'Sent Items';
                goto b;
            }
            if ($client->getFolder('Sent Messages')) {
                $moveMessage = $message->move('Sent Messages');
                $previousFolder = 'Sent Messages';
                goto b;
            }
        }
        if ($moveTofolder === 'drafts') {
            $moveMessage = $message->move('Drafts');
            $previousFolder = 'Drafts';
        }
        if ($moveTofolder === 'junk') {
            if ($client->getFolder('Junk')) {
                $moveMessage = $message->move('Junk');
                $previousFolder = 'Junk';
                goto b;
            }
            if ($client->getFolder('Junk Email')) {
                $moveMessage = $message->move('Junk Email');
                $previousFolder = 'Junk Email';
                goto b;
            }
        }
        if ($moveTofolder === 'trash') {
            if ($client->getFolder('Trash')) {
                $moveMessage = $message->move('Trash');
                $previousFolder = 'Trash';
                goto b;
            }
            if ($client->getFolder('Deleted Items')) {
                $moveMessage = $message->move('Deleted Items');
                $previousFolder = 'Deleted Items';
                goto b;
            }
        }

        b:
        $uid = $moveMessage->getAttributes()["uid"];
        Email::where('id', $id)->update(['folder' => $moveTofolder, 'previous_folder' => $previousFolder, 'email_id' => $uid]);
        foreach ($email->attachments as $value) {
            Attachment::where('id', $value->id)->update(['email_id' => $uid]);
        }

        return Redirect::back()->with('success', 'Email move successfully');
    }

    public function emailStarStatus(Request $request)
    {
        $email = Email::where('id', $request->emailId)->first();
        if ($email->is_stared === 0 || $email->is_stared === false) {
            $email->is_stared = 1;
            $email->save();
        } else {
            $email->is_stared = 0;
            $email->save();
        }
        return response()->json([
            'email' => $email
        ]);
    }

    public function draftsEmail(Request $request)
    {
        $data = array();
        $cc = array();
        if ($request['form']['cc']) {
            $cc = explode('; ', $request['form']['cc']);
            if (substr($cc[sizeOf($cc) - 1], -1) === ';') {
                $cc[sizeOf($cc) - 1] = substr($cc[sizeOf($cc) - 1], 0, -1);
            }
        }

        $email = EmailSetting::where('username', $request['form']['from_name'])->first();
        if ($email) {
            $data = array(
                'subject' => $request['form']['subject'],
                'body' => $request['form']['body'],
                'to_email' => $request['form']['to_name']
            );
        } else {
            $email = EmailSetting::where('username', $request['form']['to_name'])->first();
            if ($email) {
                $data = array(
                    'subject' => $request['form']['subject'],
                    'body' => $request['form']['body'],
                    'to_email' => $request['form']['from_name']
                );
            }
        }

        if (!$email) {
            $error = \Illuminate\Validation\ValidationException::withMessages([
                'name' => 'From & To both emails not exist in this system.'
            ]);
            throw $error;
        }

        $backup = Mail::getSwiftMailer();
        $transport = new Swift_SmtpTransport($email->smtp_outgoing_server, $email->smtp_outgoing_port, $email->smtp_outgoing_encryption);
        $transport->setUsername($email->username);
        $transport->setPassword($email->password);
        $mailtrap = new Swift_Mailer($transport);
        Mail::setSwiftMailer($mailtrap);
        $view = view('emails.reply', ["body" => nl2br($data['body'])])->render();
        $savedDateTime = date_format(Carbon::now(), "r");
        $stream = imap_open("{mail.livemail.co.uk/imap/ssl/novalidate-cert}", $email->username, $email->password);
        $boundary = "------=" . md5(uniqid(rand()));
        $header = "From: $email->username\r\n";

        if ($data['to_email']) {
            $header .= "To:" . $data['to_email'] . "\r\n";
        }

        if ($request['form']['cc'] !== null) {
            foreach ($cc as $key => $singleCc) {
                if ($key === 0) {
                    $header .= "Cc: <" . trim($singleCc) . ">";
                } else {
                    $header .= ", <" . trim($singleCc) . ">";
                }
            }
            $header .= "\r\n";
        }

        if ($data['subject']) {
            $header .= "Subject:" . $data['subject'] . "\r\n";
        }

        $header .= "Date: $savedDateTime\r\n";
        $header .= "MIME-Version: 1.0\r\n";
        $header .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n\r\n";
        $header .= "This is a multi-part message in MIME format.\r\n";
        $header .= "--$boundary\r\n";
        $header .= "Content-type:text/html; charset=iso-8859-1\r\n";
        $header .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
        $header .= $view . "\r\n\r\n";
        $header .= "--$boundary\r\n";

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $header .= "--$boundary" . "\r\n";
                $file_size = filesize($file);
                $handle = fopen($file, "r");
                $content = fread($handle, $file_size);
                fclose($handle);
                $content = chunk_split(base64_encode($content));
                $header .= "Content-Type: application/octet-stream; name=\"" . $file->getClientOriginalName() . "\"\r\n"; // use different content types here
                $header .= "Content-Transfer-Encoding: base64\r\n";
                $header .= "Content-Disposition: attachment; filename=\"" . $file->getClientOriginalName() . "\"\r\n\r\n";
                $header .= $content . "\r\n\r\n";
                $header .= "--$boundary" . "\r\n";
            }
        }

        set_time_limit(10000);
        ini_set('memory_limit', '-1');
        $cm = new ClientManager();
        $client = $cm->make([
            'host' => $email->incoming_server,
            'port' => $email->incoming_port,
            'encryption' => $email->incoming_encryption,
            'username' => $email->username,
            'validate_cert' => true,
            'password' => $email->password,
            'protocol' => $email->protocol,
        ]);
        if ($client) {
            try {
                $client->connect();
            } catch (\Exception $e) {
                $error = \Illuminate\Validation\ValidationException::withMessages([
                    'name' => 'Connection not established due to slow internet or email password incorrect.'
                ]);
                throw $error;
            }
        }

        $liveSavedMail = imap_append($stream, "{mail.livemail.co.uk/imap/ssl/novalidate-cert}Drafts", $header, "\\Draft");
        imap_close($stream);
        Mail::setSwiftMailer($backup);

        if (!$liveSavedMail) {
            return response()->json([
                'message' => 'Mail not move to drafts folder live successfully.'
            ]);
        }

        $folder = $client->getFolder('Drafts');
        $query = $folder->query();
        $emailFetchs = $query->all()->limit(1)->setFetchOrderDesc()->get();
        foreach ($emailFetchs as $message) {
            $savedDraftEmail = Email::create([
                'body' => $message->getHTMLBody(),
                'email_account_id' => $email ? $email->email_account_id : null,
                'company_id' => 1,
                'case_id' => $request['form']['case_id'] ? $request['form']['case_id'] : null,
                'draft_email_parent_id' => intval($request['form']['id']),
                'subject' => $message->getsubject(),
                'email_id' => $message->getUid(),
                'to_email' => $message->getTo() ? utf8_encode($message->to->first()->mail) : null,
                'to_name' => $message->getTo() ? utf8_encode($message->to->first()->personal) : null,
                'parent_id' => $request->email_id,
                'from_name' => $message->getFrom() ? utf8_encode($message->from->first()->personal) : null,
                'from_email' => $message->getFrom() ? utf8_encode($message->from->first()->mail) : null,
                'date' => $message->getDate(),
                'folder' => 'drafts',
                'previous_folder' => 'Drafts'
            ]);
            if ($message->getAttachments()) {
                foreach ($message->getAttachments() as $attachment) {
                    if ($attachment->size < 1728640) {
                        $content = $attachment->content;
                        $file = $attachment;
                        $format = $attachment->getExtension();
                        $path = storage_path('app/public/images/');
                        $attachment->save($path, $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : $attachment->getName());
                        Attachment::create([
                            'attachment_id' => $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : null,
                            'email_id' => $attachment->getMessage()->getAttributes()['uid'],
                            'name' => $attachment->getAttributes()['id'] ? null : $attachment->getName(),
                            'url' => '/storage/images/' . $attachment->getAttributes()['id'] ? $attachment->getAttributes()['id'] : $attachment->getName(),
                            'content_type' => $format,
                            'is_inline' => $attachment->getAttributes()['disposition'] && $attachment->getAttributes()['disposition']->get()[0] == 'inline',
                            'content_id' => $attachment->getName(),
                            'size' => $attachment->size,
                        ]);
                    }
                }
            }
            if ($message->cc) {
                $ccEmails = $message->cc;
                foreach ($ccEmails->get("values") as $singleCcEmail) {
                    $ccEmailExist = EmailCc::where('address', $singleCcEmail->mail)->first();
                    if (!$ccEmailExist) {
                        $savedCcEmail = EmailCc::create([
                            'name' => $singleCcEmail->mailbox ? $singleCcEmail->mailbox : null,
                            'address' => $singleCcEmail->mail ? $singleCcEmail->mail : null,
                        ]);
                        $savedCcEmail->emailable()->create([
                            'email_id' => $savedDraftEmail->id,
                        ]);
                    } else {
                        $ccEmailExist->emailable()->create([
                            'email_id' => $savedDraftEmail->id,
                        ]);
                    }
                }
            }
        }

        return response()->json([
            'message' => 'Mail move to drafts folder live successfully.'
        ]);
    }

    public function export($id)
    {
        $attachment = Attachment::where('id', $id)->firstOrFail();

        if ($attachment->content_id) {
            $data = $attachment->content_id;
        }

        return response()->download(storage_path('app/public/images/' . $data));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    private function fetchEmail($emailSetting)
    {


        $client = new ImapConnect();

        $client = $client->imapClientConnection($emailSetting);

        if ($client) {
            $folders = $client->getFolders($hierarchical = true);

            // Class for Import emails in to database
            $importEmail = new ImportEmail();
            $importEmail = $importEmail->importEmail($folders, $emailSetting);

            Email::insert($importEmail['data']);
            Attachment::insert($importEmail['attachmentData']);
            $client->disconnect();

        }
//
//        $emailSettings = EmailSetting::where('status', 1)->get();
//
//        return dispatch(new ImportEmailsJob($emailSetting));
    }

    private function cleanSubject($subject)
    {
        if (Str::of($subject)->startsWith('RE:') || Str::of($subject)->startsWith('Re:')) {
            return Str::of($subject)->after(':')->trim();
        }
        return $subject;
    }

    public function allEmail(Request $request)
    {
        $emails = Email::query();
        $emails = $this->search($emails, [
            'from_name',
            'from_email',
            'subject'
        ]);
        if ($request->has('direction')) {
            $columns = $this->sortables($request);
            $emails = $this->sort($emails, $columns, $request->get('direction'));
        }
        $colors = [
            'default' => '#606003',
            'info@ejogga.com' => '#5BFF33',
            'info@boomtekk.com' => '#33FFDA',
            'info@xstreamgym.com' => '#FF8D33',
            'delivery@ejogga.com' => '#C4FF33',
            'care@xstreamgym.com' => '#606003',
            'info@stockovers.co.uk' => '#876C6C',
            'care@bingbangbosh.com' => '#FF4933',
            'delivery@boomtekk.com' => '#33F0FF',
            'info@bingbangbosh.com' => '#FFCE33',
            'info@xstreamgymuk.com' => '#3393FF',
            'care@xstreamgymuk.com' => '#F597B2',
            'aron.adams@boomtekk.com' => '#524848',
            'delivery@xstreamgym.com' => '#FE2A67',
            'support@bingbangbosh.com' => '#33B8FF',
            'mo.allen@bingbangbosh.com' => '#C433FF',
            'alex.adams@xstreamgym.com' => '#DE2AFE',
            'delivery@stockovers.co.uk' => '#F59797',
            'Delivery@bingbangbosh.com' => '#91561a',
            'alex.adams@bingbangbosh.com' => '#3342FF',
            'mariah.ellie@bingbangbosh.com' => '#8333FF',
        ];

        $emails = $emails->with('attachments', 'inlineAttachments', 'childEmails.attachments')->where('folder', 'INBOX')
            ->where('parent_id', null)
            ->orderBy('email_id', 'DESC')->paginate();
        $emailSettings = EmailSetting::where('status', 1)->orderBy('username')->get();
        $params = $request->all();

        $inboxCount = Email::where('folder', 'INBOX')->count();
        $trashCount = Email::where('folder', 'trash')->count();
        $junkCount = Email::where('folder', 'Junk')->count();
        $sentCount = Email::where('folder', 'Sent')->count();
        $archiveCount = Email::where('folder', 'Archive')->count();

        return Inertia::render('EmailFatch/Index', [
            'emails' => $emails->withQueryString(),
            'inboxCount' => $inboxCount,
            'trashCount' => $trashCount,
            'junkCount' => $junkCount,
            'archiveCount' => $archiveCount,
            'sentCount' => $sentCount,
            'emailSettings' => $emailSettings,
            'colors' => $colors
        ]);
    }
}
