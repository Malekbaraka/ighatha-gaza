<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // مهم
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    // الحقول المتاحة للتعبئة
    protected $fillable = [
        'email',
        'password',       // لبعض الجداول
        'password_hash',  // لبعض الجداول القديمة
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'password_hash',
        'remember_token',
    ];

    /**
     * ترجيع كلمة المرور المخزنة للحارس Auth
     * يدعم كلا العمودين: password أو password_hash
     */
    public function getAuthPassword()
    {
        return $this->password_hash ?? $this->password;
    }
}
