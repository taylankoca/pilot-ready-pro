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
            Flash::error('Kullanıcı bulunamadı.');
            return;
        }

        $recipient = trim((string) $user->email);
        if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            Flash::error('Kullanıcının geçerli bir e-posta adresi yok.');
            return;
        }

        $fullname = trim((string) $user->fullname);
        if ($fullname === '') {
            $fullname = 'Değerli kullanıcımız';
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
            Flash::error('Yeni şifre kaydedilemedi: ' . $e->getMessage());
            return;
        }

        $loginUrl = trim((string) env('APP_LOGIN_URL', ''));
        if ($loginUrl === '') {
            $loginUrl = rtrim((string) env('APP_URL', ''), '/');
        }

        $subject = '[PilotReadyPro] Yeni Şifreniz';
        $body = "Merhaba {$fullname},\n\n"
              . "PilotReadyPro hesabınız için yeni bir şifre oluşturuldu.\n\n"
              . "E-posta: {$recipient}\n"
              . "Yeni şifreniz: {$newPassword}\n\n";

        if ($loginUrl !== '') {
            $body .= "Giriş yapmak için: {$loginUrl}\n\n";
        }

        $body .= "Güvenliğiniz için lütfen giriş yaptıktan sonra şifrenizi en kısa sürede değiştirin.\n\n"
               . "Saygılarımızla,\nPilotReadyPro Ekibi";

        try {
            Mail::raw($body, function ($message) use ($recipient, $fullname, $subject) {
                $message->to($recipient, $fullname);
                $message->subject($subject);
            });

            Flash::success('Yeni şifre oluşturuldu ve ' . $recipient . ' adresine gönderildi.');
        } catch (\Exception $e) {
            Log::warning('New password email could not be sent.', [
                'user_id' => (int) $user->id,
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);
            Flash::error('Şifre kaydedildi ancak e-posta gönderilemedi: ' . $e->getMessage());
        }
    }

    protected function generateRandomPassword($length = 6)
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $max = strlen($alphabet) - 1;

        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $alphabet[random_int(0, $max)];
        }

        return $password;
    }
}
