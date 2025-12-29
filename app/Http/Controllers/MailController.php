<?php

namespace App\Http\Controllers;

use App\Mail\TestMail;
use App\Mail\MailNotify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function sendMail()
    {
        $details = [
            'title' => 'this is from admin',
            'body'  => 'this is mail body',
        ];

        Mail::to('abe@gmail.com')->send(new TestMail($details));

        return "Mail sent successfully";
    }
}
