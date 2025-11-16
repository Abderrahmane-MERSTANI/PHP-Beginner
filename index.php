<?php 


    class Maclasse{

        //constructeur : methode magic (_ _)
        public function __construct($arg){
            $this->att=$arg;
        }

        //destructeur:
        public function __destruct(){
            unset($this->att);
        }

        // un atribut :
        public $att=10;
        
        //function :
        public function fatt(){
            echo $this->att;
        }

        public function __get($arg){
            return $this->$arg;
        }

    }

    //creation d'un objet :
    $ob = new Maclasse(25);

    //afficher un variable :
    echo $ob->att;

?>