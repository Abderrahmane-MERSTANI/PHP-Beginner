<?php 
    class Maclasse{
        private $att;
        const TVA=20; // instance pour eviter un code muet
        public function __construct($arg){
            $this->prix_TTC=$arg+$arg*self::TVA/100;     // self reference a la classe courante (comme This)
        }
        public function getTTC(){
            return $this->prix_TTC;
        }
    }
    $ob=new Maclasse(100);
    echo $ob->getTTC();
?>