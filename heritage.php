<?php 
    abstract class Mere{
        private $att;
        public function __construct($arg){
            $this->att=$arg;
        }
        public function __getAtt(){
            return $this->att;
        }
        abstract public function getSquare();  //prototype de la methode abstraite pour la redefinir dans la class fille
    }

    class fille extends Mere{
        public function __construct($arg){
            parent::__construct($arg);    //parent pour faire reference a la classe mere
            $this->att/=2;
        }
        public function getSquare(){
            return $this->att**2;
        }
    }

    $ob=new fille(100);
    echo $ob->getSquare();
    
?>