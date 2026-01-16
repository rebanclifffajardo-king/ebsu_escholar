
<?php 
$form_id=$_GET['id'];
$scholarship = new Scholarship();
$sql = "SELECT * FROM tbl_scholarship WHERE id='$form_id' ";

$query = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($query)){
 $scholarship->id =  $row["id"];
 $scholarship->title =  $row["title"]; 
 $scholarship->description =  $row["description"]; 
 $scholarship->apply_status =  $row["apply_status"];
 $scholarship->min_grade =  $row["min_grade"];
 $scholarship->bg_image =  $row["bg_image"];
 $scholarship->activate =  $row["activate"];
}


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