<?php
namespace App\Service;

use App\Constants\BackendCode;
use App\Exception\BackendException;
use App\Model\Admin;

class AdminService
{

    /**
     * @param $username
     * @param $password
     * @return Admin
     * @throws BackendException
     */
    public function add($username,$password)
    {
        return Admin::firstOrCreate(['username'=>$username,'password'=>md5($password)]);
    }
}
