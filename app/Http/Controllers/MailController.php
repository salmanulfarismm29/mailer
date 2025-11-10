<?php

namespace App\Http\Controllers;

use App\Mail\MailSender;
use App\Models\HrMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function sendMail(Request $request)
    {
        $request->validate([
            'emails' => 'required|string',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        try {
            $emails = explode(',', $request->emails);
            $resumePath = storage_path('app/public/resume/salman-resume.pdf');

            foreach ($emails as $email) {
                $email = trim($email);

                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    try {
                        Mail::to($email)->queue(new MailSender(
                            $request->subject,
                            $request->body,
                            $resumePath
                        ));

                        HrMail::create([
                            'email' => $email,
                            'subject' => $request->subject,
                            'body' => $request->body,
                            'attachment' => basename($resumePath),
                            'status' => 'sent',
                        ]);
                    } catch (\Throwable $e) {
                        HrMail::create([
                            'email' => $email,
                            'subject' => $request->subject,
                            'body' => $request->body,
                            'attachment' => basename($resumePath),
                            'status' => 'failed',
                            'error_message' => $e->getMessage(),
                        ]);
                    }
                }
            }

            return back()->with('success', 'Emails sent successfully!');
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return back()->with('error', 'An error occurred while sending emails.');
        }
    }
}
