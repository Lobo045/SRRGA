<?php 
  $filter_01  = remove_junk($db->escape($_POST['data-01']));//Presentación

  $arrayText = explode(" ", $filter_01);
  $acronym = "";
  foreach ($arrayText as $word)   {
    $arrayLetters = str_split($word, 2);
    $acronym =  $acronym . $arrayLetters['0'];
  } 
  $data_letter = $acronym;
  $data_letter = strtoupper($data_letter);
?>
