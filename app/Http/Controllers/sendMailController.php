<?php

namespace App\Http\Controllers;

use App\Models\MailAdress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Collection;

class sendMailController extends Controller
{
    public function send_to_schools(Request $request)
    {
        $subject = $request->input('subject');
        $body = $request->input('message');
        $inputEmails = $request->input('emails', []);

        // Basic validation
        if (empty($subject) || empty($body)) {
            return response()->json(['error' => 'subject and message are required'], 422);
        }

        try {
            // Build a collection of targets with email and optional name
            $targets = collect();

            if (is_array($inputEmails) && count($inputEmails) > 0) {
                // Try to find matching users to get names when available
                $foundUsers = User::whereIn('email', $inputEmails)->select('email', 'name')->get();
                $foundEmails = $foundUsers->pluck('email')->all();

                // Add found users (with names)
                foreach ($foundUsers as $u) {
                    $targets->push((object)[
                        'email' => $u->email,
                        'name' => $u->name ?? '',
                    ]);
                }

                // For emails not present in users table, add them with empty name
                $missing = array_diff($inputEmails, $foundEmails);
                foreach ($missing as $m) {
                    $targets->push((object)[
                        'email' => $m,
                        'name' => '',
                    ]);
                }
            } else {
                // No emails provided: fallback to all users with an email
                $users = User::whereNotNull('email')->select('email', 'name')->get();
                foreach ($users as $u) {
                    $targets->push((object)[
                        'email' => $u->email,
                        'name' => $u->name ?? '',
                    ]);
                }
            }

            $sentCount = 0;
            $errors = [];

            // It's better to queue mails for large lists. Here we send synchronously but without sleep.
            foreach ($targets as $t) {
                try {
                    Mail::send(
                        'emails.schools_send_notification',
                        [
                            'body' => $body,
                            'school_name' => $t->name ?? '',
                        ],
                        function ($message) use ($subject, $t) {
                            $message->to($t->email)->subject($subject);
                        }
                    );
                    $sentCount++;
                } catch (\Throwable $inner) {
                    // Collect errors but continue sending others
                    $errors[] = [
                        'email' => $t->email,
                        'error' => $inner->getMessage(),
                    ];
                }
            }

            return response()->json([
                'message' => 'Emails processed',
                'attempted' => $targets->count(),
                'sent' => $sentCount,
                'errors' => $errors,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    public function send_to_personnals(Request $request)
    {
        $subject = $request->input('subject');
        $body = $request->input('message');
        $inputEmails = $request->input('emails', []);

        // Basic validation
        if (empty($subject) || empty($body)) {
            return response()->json(['error' => 'subject and message are required'], 422);
        }

        try {
            $targets = collect();

            if (is_array($inputEmails) && count($inputEmails) > 0) {
                foreach ($inputEmails as $e) {
                    // normalize simple strings only
                    $targets->push((object)[ 'email' => $e ]);
                }
            } else {
                // fallback to MailAdress table
                $mail_adresses = MailAdress::whereNotNull('email')->select('email')->get();
                foreach ($mail_adresses as $m) {
                    $targets->push((object)[ 'email' => $m->email ]);
                }
            }

            $sentCount = 0;
            $errors = [];

            foreach ($targets as $t) {
                try {
                    Mail::send(
                        'emails.personnals_send_notification',
                        [
                            'body' => $body,
                        ],
                        function ($message) use ($subject, $t) {
                            $message->to($t->email)->subject($subject);
                        }
                    );
                    $sentCount++;
                } catch (\Throwable $inner) {
                    $errors[] = [
                        'email' => $t->email,
                        'error' => $inner->getMessage(),
                    ];
                }
            }

            return response()->json([
                'message' => 'Emails processed',
                'attempted' => $targets->count(),
                'sent' => $sentCount,
                'errors' => $errors,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    // public function verify_school_login
}