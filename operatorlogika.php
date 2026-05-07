<?php
   $x = true;
   $y = false;

   echo var_dump($x and $y);    //menghasilkan nilai false
   echo var_dump($x or $y);    //menghasilkan nilai true
   echo var_dump($x xor $y);     //menghasilkan nilai true 
   echo var_dump(!$x);     //menghasilkan nilai false 
?>