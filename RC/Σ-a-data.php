<?php
  $all_tact = find_allactive('tip_act');
  $all_acs  = find_allactive('tip_acto');
  $all_dept = find_allactive('user_area');
  $user     = current_user();
  $usid     = remove_junk(ucfirst($user['id']));
  $depto    = remove_junk(ucfirst($user['user_dept']));
  $uspos    = remove_junk(ucfirst($user['user_carg']));
  $date     = make_date(); //Fecha
  $date_g   = date_full($date);
  $Month    = date('m');
  $Year     = date('Y');
  $rec_add  = date('YmdHis');

  $data_id        = $_GET['data'];
  $id_decry       = spec_cha_d($data_id);

  $data_select  = $_GET['select'];
  if(isset($data_select)){$select_decry = spec_cha_d($data_select);}
  else{$select_decry = '0';}

  $docs_view    = find_by_id('s_binnacle_rc',$id_decry);
  $doc_edit     = find_by_id('s_binnacle_rc',$id_decry);
  $results      = find_by_id('s_binnacle_rc',$id_decry);

  $record       = remove_junk($docs_view['record']);
  $data_r       = remove_junk($docs_view['record']);
  $flog         = find_rec($record);


  $file_dir_i   = decri_d_form(remove_junk($docs_view['file_dir_i']));
  $file_name_i  = decri_d_form(remove_junk($docs_view['file_name_i']));
  $dir_i        = $file_dir_i.'/'.$file_name_i;
?>

<script>
	function checknh(value){
		if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-1").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-1").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-2").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-2").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-3").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-3").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-4").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-4").disabled=true;
		}
    if(value==true)
		{
			// habilitamos
		document.getElementById("data-u-5").disabled=false;
		}else if(value==false){
		// deshabilitamos
		document.getElementById("data-u-5").disabled=true;
		}
	}
</script>

<script type="text/javascript">
  function wordcounter_1(this_field) {
	show_word_count = true;
	show_char_count = false;
	var char_count = this_field.value.length;
	var fullStr = this_field.value + " ";
	var initial_whitespace_rExp = /^[^A-Za-z0-9]+/gi;
	var left_trimmedStr = fullStr.replace(initial_whitespace_rExp, "");
	var non_alphanumerics_rExp = rExp = /[^A-Za-z0-9']+/gi;
	var cleanedStr = left_trimmedStr.replace(non_alphanumerics_rExp, " ");
	var splitString = cleanedStr.split(" ");
	var word_count = splitString.length -1;
	if (fullStr.length <2) {
	word_count = 0;
	}
	if (word_count == 1) {
	wordOrWords = " palabra";
	}
	else {
	wordOrWords = " palabras";
	}
	if (char_count == 1) {
	charOrChars = " car&aacute;cter";
	} else {
	charOrChars = " caracteres";
	}
  document.getElementById('counted_1').innerHTML = "    " + word_count + wordOrWords + "\n" + "    " + char_count + charOrChars;
  }

  function wordcounter_2(this_field) {
	show_word_count = true;
	show_char_count = false;
	var char_count = this_field.value.length;
	var fullStr = this_field.value + " ";
	var initial_whitespace_rExp = /^[^A-Za-z0-9]+/gi;
	var left_trimmedStr = fullStr.replace(initial_whitespace_rExp, "");
	var non_alphanumerics_rExp = rExp = /[^A-Za-z0-9']+/gi;
	var cleanedStr = left_trimmedStr.replace(non_alphanumerics_rExp, " ");
	var splitString = cleanedStr.split(" ");
	var word_count = splitString.length -1;
	if (fullStr.length <2) {
	word_count = 0;
	}
	if (word_count == 1) {
	wordOrWords = " palabra";
	}
	else {
	wordOrWords = " palabras";
	}
	if (char_count == 1) {
	charOrChars = " car&aacute;cter";
	} else {
	charOrChars = " caracteres";
	}
  document.getElementById('counted_2').innerHTML = "    " + word_count + wordOrWords + "\n" + "    " + char_count + charOrChars;
  }
</script>