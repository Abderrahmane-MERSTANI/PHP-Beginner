<?php 
    interface class Mere{               // interface = classe entierement abstraite ( Tous les methodes qu'il contient sont abstraits sans fair "abstract" mais il faut une surcharge dans les classes filles)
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

    
    
?>