<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserManagement extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'birth_date',
        'status',
        'about',
        'photo',
    ];


    public function getAge()
    {
        $birthDate = new \DateTime($this->birth_date);
        $today = new \DateTime();
        $age = $today->diff($birthDate)->y;
        return $age;
    }



}
