<?php 
  $filter_02  = remove_junk($db->escape($_POST['data-2']));//Presentación

  $arrayText = explode(" ", $filter_02);
  $acronym = "";
  foreach ($arrayText as $word)   {
    $arrayLetters = str_split($word, 2);
    $acronym =  $acronym . $arrayLetters['0'];
  } 
  $data_letter = $acronym;
  $data_letter = strtoupper($data_letter);
?>
