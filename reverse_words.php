<?php
function reverseWords($str) {
  
  $holding_array = [];
  $position_of_spaces = [];
  $holding_string = "";
  $final_string = "";
  
  for ($i = 0; $i < strlen($str); $i++){
    
    if ($str[$i] != " "){
      $holding_string .=  $str[$i];
    } else { // Once a space is found, adds the completed word to the array
      array_push($holding_array, $holding_string);
      $holding_string = "";
      
    }
    
  }
    array_push($holding_array, $holding_string); //Adds the final word after exiting the loop
    $holding_string = "";
  
 foreach ($holding_array as $var){
   if ($var != $holding_array[0]){
     $final_string .= " ";
   }
   for ($i = strlen($var) - 1; $i > -1 ; $i--){
      $final_string .= $var[$i];
   }
 } 
  
  return $final_string;
  
}