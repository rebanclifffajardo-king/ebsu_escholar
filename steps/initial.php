
<?php  


$sql = "SELECT * FROM tbl_districtbarangay ORDER BY Barangay ASC";
$barangayresult=$conn->query($sql);
$d1="";$d2="";$d3="";
	while($barangayrow=$barangayresult->fetch_array(MYSQLI_NUM)){
		$getd=explode(' ', $barangayrow[1]); $setd='';
		foreach($getd as $d){ $setd.=$d[0]; }
		if($barangayrow[1]=='District 1'){
			$brgy1="$barangayrow[2]";
			$d1.='<option value="'.$barangayrow[0].'">'.$brgy1.'</option>';
		}elseif($barangayrow[1]=='District 2'){
			$d2.='<option value="'.$barangayrow[0].'">'.$barangayrow[2].'</option>';
		}else{
			$d3.='<option value="'.$barangayrow[0].'">'.$barangayrow[2].'</option>';
		}
	}

?>