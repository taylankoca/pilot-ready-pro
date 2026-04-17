<?php namespace Livstag\PilotReadyApi\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use Flash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livstag\PilotReadyApi\Models\User as PilotUser;

class Users extends Controller
{
    public $implement = [        'Backend\Behaviors\ListController',        'Backend\Behaviors\FormController'    ];
    
    public $listConfig = 'config_list.yaml';
    public $formConfig = 'config_form.yaml';

    public $requiredPermissions = [
        'pilotreadypro' 
    ];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Livstag.PilotReadyApi', 'piplotreadypro', 'users');
    }

    public function onSendNewPassword($recordId = null)
    {
        $user = PilotUser::find((int) $recordId);
        if (!$user) {
            Flash::error('User not found.');
            return;
        }

        $recipient = trim((string) $user->email);
        if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            Flash::error('User does not have a valid email address.');
            return;
        }

        $fullname = trim((string) $user->fullname);
        if ($fullname === '') {
            $fullname = 'there';
        }

        $newPassword = $this->generateRandomPassword();

        try {
            $user->password = $newPassword;
            $user->save();
        } catch (\Exception $e) {
            Log::warning('New password could not be saved.', [
                'user_id' => (int) $user->id,
                'error' => $e->getMessage(),
            ]);
            Flash::error('New password could not be saved: ' . $e->getMessage());
            return;
        }

        $subject = '[PilotReadyPro] Your new password';
        $body = "Hello {$fullname},\n\n"
              . "A new password has been generated for your PilotReadyPro account.\n\n"
              . "Email: {$recipient}\n"
              . "New password: {$newPassword}\n\n"
              . "For your security, please sign in and change this password as soon as possible.\n\n"
              . "Best regards,\nPilotReadyPro Team";

        try {
            Mail::raw($body, function ($message) use ($recipient, $fullname, $subject) {
                $message->to($recipient, $fullname);
                $message->subject($subject);
            });

            Flash::success('New password generated and emailed to ' . $recipient);
        } catch (\Exception $e) {
            Log::warning('New password email could not be sent.', [
                'user_id' => (int) $user->id,
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);
            Flash::error('Password saved but email could not be sent: ' . $e->getMessage());
        }
    }

    protected function generateRandomPassword($length = 12)
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
        $symbols = '!@#$%^&*';
        $max = strlen($alphabet) - 1;
        $maxSym = strlen($symbols) - 1;

        $password = '';
        for ($i = 0; $i < $length - 2; $i++) {
            $password .= $alphabet[random_int(0, $max)];
        }

        $password .= $symbols[random_int(0, $maxSym)];
        $password .= (string) random_int(0, 9);

        return str_shuffle($password);
    }
}
