<?php
    class Solucion6{
        private $option;

        //metodos 
        public function setOpcion($opcion){
            $this->option = $opcion;
        }

        public function motrarPrimerDigito(){
            $primerCaracter = $this->option;
            echo "<table border>
                <tr>
                    <td>
                        $primerCaracter[0]
                    </td>
                </tr>
            </table>";
        }
        public function motrarUltimoDigito(){
            $ultimoCaracter = $this->option;
            echo $ultimoCaracter[strlen($ultimoCaracter) - 1];
        }
        public function mostrarCaracteres(){
            $palabra = $this->option;
            $longitud = strlen($palabra);
        
            for($i=0; $i<$longitud;$i++){
                echo "<tr>".$palabra[$i]."</tr> <br>";
            }
        }
    }


?>
