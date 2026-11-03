<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * SMTP settings saved from Admin > Settings > Mail. Applied to the mail config just before sending,
 * so pages that never send mail never touch them. The password is stored encrypted.
 */
class MailSettings
{
    public static function configured(): bool
    {
        return setting('mail_host') && setting('mail_username') && setting('mail_password');
    }

    public static function apply(): bool
    {
        if (! self::configured()) {
            return false;
        }

        try {
            $password = Crypt::decryptString((string) setting('mail_password'));
        } catch (DecryptException) {
            return false;
        }

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => setting('mail_host'),
            'mail.mailers.smtp.port' => (int) setting('mail_port', 465),
            'mail.mailers.smtp.scheme' => setting('mail_encryption', 'ssl') === 'ssl' ? 'smtps' : 'smtp',
            'mail.mailers.smtp.username' => setting('mail_username'),
            'mail.mailers.smtp.password' => $password,
            'mail.mailers.smtp.timeout' => 20,
            'mail.from.address' => setting('mail_from_address') ?: setting('mail_username'),
            'mail.from.name' => setting('mail_from_name') ?: setting('site_name', 'SF Enterprise'),
        ]);
        app('mail.manager')->forgetMailers();

        return true;
    }

    /** Where job applications are sent: the careers address, else the main contact email. */
    public static function careersInbox(): ?string
    {
        return setting('careers_email') ?: setting('email') ?: null;
    }

    /** Where dealership applications are announced: the main contact email. */
    public static function dealershipInbox(): ?string
    {
        return setting('email') ?: null;
    }
}
