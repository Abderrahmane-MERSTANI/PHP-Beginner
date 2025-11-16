<?php 
    class Maclasse{
        public function ValidName($name){
            if(preg_match('/^[A-Za-z]+$/',$name)){
                return true;
            }
            else{
                return false;
            }
        }
        public function ValidEmail($email){
            if(filter_var($name,FILTER_VALIDATE_EMAIL)){
                return true;
            }
            else{
                return false;
            }
        }
        public function VerifieTele($num){
            if(preg_match('/^0[67][0-9]{8}$/',$num)){
                return true;
            }
            else{
                return false;
            }
        }
        public function ValidPassword($pass,$min=6){
            $somme=preg_match("#[A-Z]#",$arg)+preg_match("#[a-z]#",$arg)+preg_match("#[0-9]#",$arg);
            if(strlen($arg)>=$min && $somme==3){
                return true;
            }
            else{
                return false;
            }
        }
    }
    
?>