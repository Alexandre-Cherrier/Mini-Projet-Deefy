<?php

namespace iutnc\deefy\auth ;

class AuthnProvider {


    public static function signin(String $email, String $password): bool{

        DeefyRepository::setConfig('db.config.ini');
        $r = DeefyRepository::getInstance();
        if(password_verify($password, $r->getHashPassword($email))){
            // TODO : gérer la session
        }
    }
}