<?php

$strings = ["Hello", "World", "PHP", "Programming"];
$vowels=['a','e','i','o','u','A','E','I','O','U'];

foreach($strings as $str){

    $vowelcount=0;
    $reverse='';
    $strLength=strlen($str);
    //echo "$str is $strLength\n";
    
    /* Counting Vowel*/
  for($i=0;$i<$strLength;$i++){
    $characters=$str[$i];
        //echo "$characters \n";
    foreach($vowels as $vowel){
          if($characters === $vowel){
            //echo $characters;
            $vowelcount++;
            break;   
        }
    }  
  }

/*Reverse String*/
  $revstr=$strLength-1;
  for($j=$revstr;$j>=0;$j--){
    $reverse .=$str[$j];
  }

  echo " Original String: $str, Vowel Count: $vowelcount, Reversed String: $reverse \n"; 

}
?>

