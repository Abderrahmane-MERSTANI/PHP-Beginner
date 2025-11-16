<?php 

    namespace myspace;       // pour charges des fonctions d'un dossier different

    interface class Mere{              
        public function getDate();
        public function setDate();
    }

    class fille extends Mere{
        public function getDate(){
            // Du code
        }
        public function setDate(){
            // autre code
        }
    }

    $ob=new \myspace\Myclass();      // appel de la fonction
    
?>