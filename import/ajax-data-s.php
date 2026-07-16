<?php
/* Database connection start */

include "conn.php";

$conn = mysqli_connect($dbHost, $dbUser, $dbPass , $dbName) or die("Connection failed: " . mysqli_connect_error());

/* Database connection end */


// storing  request (ie, get/post) global array to a variable  
$requestData= $_REQUEST;


$columns = array( 
// datatable column index  => database column name
	0 => 'id',
    1 => 'semester',
	2 => 'tgl_transaksi',
	3 => 'anggota_id',
	4 => 'jenis_id',
	5 => 'jumlah',
	6 => 'keterangan',
	7 => 'akun',
	8 => 'dk',
	9 => 'kas_id',
	10 => 'update_data',
	11 => 'user_name',
	12 => 'nama_penyetor',
	13 => 'no_identitas',
	14 => 'alamat',

);

// getting total number records without any search
$sql = "SELECT  id, tgl_transaksi, anggota_id,	jenis_id,	jumlah,	keterangan,	akun,	dk,	kas_id,	update_data,	user_name,	nama_penyetor,	no_identitas,	alamat";
$sql.=" FROM tbl_trans_sp";
$query=mysqli_query($conn, $sql) or die("ajax-data-s.php: get Nilai");
$totalData = mysqli_num_rows($query);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


if( !empty($requestData['search']['value']) ) {
	// if there is a search parameter
	$sql = "SELECT  id, tgl_transaksi, anggota_id,	jenis_id,	jumlah,	keterangan,	akun,	dk,	kas_id,	update_data,	user_name,	nama_penyetor,	no_identitas,	alamat";
	$sql.=" FROM tbl_trans_sp";
	$sql.=" WHERE id LIKE '".$requestData['search']['value']."%' ";    // $requestData['search']['value'] contains search parameter
	$sql.=" OR tgl_transaksi LIKE '".$requestData['search']['value']."%' ";
	$sql.=" OR anggota_id LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR jenis_id LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR jumlah LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR keterangan LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR akun LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR dk LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR update_data LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR user_name LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR nama_penyetor LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR no_identitas LIKE '".$requestData['search']['value']."%' ";
    $sql.=" OR alamat LIKE '".$requestData['search']['value']."%' ";
    
	$query=mysqli_query($conn, $sql) or die("ajax-data-s.php: get Nilai");
	$totalFiltered = mysqli_num_rows($query); // when there is a search parameter then we have to modify total number filtered rows as per search result without limit in the query 

	$sql.=" ORDER BY ". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."   LIMIT ".$requestData['start']." ,".$requestData['length']."   "; // $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc , $requestData['start'] contains start row number ,$requestData['length'] contains limit length.
	$query=mysqli_query($conn, $sql) or die("ajax-data-s.php: get Nilai"); // again run query with limit
	
} else {	

	$sql = "SELECT  id, tgl_transaksi, anggota_id,	jenis_id,	jumlah,	keterangan,	akun,	dk,	kas_id,	update_data,	user_name,	nama_penyetor,	no_identitas,	alamat";
	$sql.=" FROM tbl_trans_sp";
	$sql.=" ORDER BY ". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."   LIMIT ".$requestData['start']." ,".$requestData['length']."   ";
	$query=mysqli_query($conn, $sql) or die("ajax-data-s.php: get Nilai");   
	
}

$data = array();
while( $row=mysqli_fetch_array($query) ) {  // preparing an array
	$nestedData=array(); 

	$nestedData[] = $row["id"];
    $nestedData[] = $row["tgl_transaksi"];
	$nestedData[] = $row["anggota_id"];
	$nestedData[] = $row["jenis_id"];
    $nestedData[] = $row["jumlah"];
    $nestedData[] = $row["keterangan"];
    $nestedData[] = $row["akun"];
    $nestedData[] = $row["dk"];
    $nestedData[] = $row["kas_id"];
    $nestedData[] = $row["update_data"];
    $nestedData[] = $row["user_name"];
    $nestedData[] = $row["nama_penyetor"];
    $nestedData[] = $row["alamat"];
    
    /** $nestedData[] = '<td><center>
                     <a href="edit-siswa.php?kd='.$row['kode_siswa'].'"  data-toggle="tooltip" title="Edit" class="btn btn-sm btn-primary"> <i class="glyphicon glyphicon-edit"></i> </a>
				     <a href="hapus-siswa.php?kd='.$row['kode_siswa'].'"  data-toggle="tooltip" title="Delete" onclick="return confirm(\'Anda yakin akan menghapus data '.$row['nama_siswa'].'?\')" class="btn btn-sm btn-danger"> <i class="glyphicon glyphicon-trash"> </i> </a>
	                 </center></td>';		**/
	
	$data[] = $nestedData;
    
}



$json_data = array(
			"draw"            => intval( $requestData['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw. 
			"recordsTotal"    => intval( $totalData ),  // total number of records
			"recordsFiltered" => intval( $totalFiltered ), // total number of records after searching, if there is no searching then totalFiltered = totalData
			"data"            => $data   // total data array
			);

echo json_encode($json_data);  // send data as json format

?>
