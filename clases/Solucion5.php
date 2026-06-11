<?php
    class Solucion5{
        private $numInicio;
        private $numFinal;

        public function setNumInicio($numInicio){
            $this->numInicio = $numInicio;
        }
        public function setNumFinal($numFinal){
            $this->numFinal = $numFinal;
        }

        public function calcularNumeros(){
            $numMayor = 0;
            if($this->numInicio > $this->numFinal){
                $numMayor = $this->numInicio;
                $this->numInicio = $this->numFinal;
                $this->numFinal = $numMayor; 

            }
            for ($i = $this->numInicio; $i<=$this->numFinal; $i++){
                if($i % 2==0){
                    echo "<br> numero par encontrado: ".$i;
                }
            }
        }
        public function verificarMayorMenor(){
            if($this->numInicio > $this->numFinal){
                echo "<br> $this->numInicio es mayor que $this->numFinal";
            }elseif($this->numFinal>$this->numInicio){
                echo "<br> $this->numFinal es mayor que $this->numInicio";
            }else {
                echo "<br> Los numeros son iguales";
            }
        }

    }


?>