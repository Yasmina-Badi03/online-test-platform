<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestResultMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $testName;
    public $moduleName;
    public $score;
    public $validation;
    public $dateTest;

    public function __construct($user, $testName, $moduleName,$score, $validation, $dateTest)
    {
        $this->user = $user;
        $this->testName = $testName;
        $this->moduleName= $moduleName;
        $this->score = $score;
        $this->validation = $validation;
        $this->dateTest = $dateTest;
    }

    public function build()
    {
        return $this->subject('Résultat de votre test')
                    ->view('emails.test-result');
    }
}