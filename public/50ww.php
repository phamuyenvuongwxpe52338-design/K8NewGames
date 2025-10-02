<?php

$mysql_server="localhost";
$mysql_username="root";
$mysql_password="leyuapi";
$mysql_database="ziji";
$db=new mysqli($mysql_server,$mysql_username,$mysql_password,$mysql_database);
if(mysqli_connect_error()){
echo 'Could not connect to database.';
exit;
}
$name = $_GET['name'];

if($name == 'qiandao'){
	$url = 'http://50ww.kanfu8.com/index/User/usign.html';
	//asc从小到大，desc从大到小
	$result=$db->query("SELECT * FROM 50ww order by id asc");
	$datas = array();
	while($row = mysqli_fetch_assoc($result)) {
		$datas[] = $row;
    }
	foreach($datas as $key => $value){
		$keys = $value['key'];
		$data = https_request_qiandao($url,$keys);
		$data = json_decode($data,true);
		$sql = "UPDATE 50ww SET `qiandao`='".$data['msg']."' WHERE `key`= '".$keys."'";
		$result=$db->query($sql);
	}
	die();
}

if($name == 'duihuan'){
	$acc = $_GET['username'];
	$h1 = $_GET['jifen'];
	$type = $_GET['type'];
	$gid = $_GET['gid'];
	$datad = array();
	$datad['acc'] = $acc;
	$datad['h1'] = $h1;
	$datad['type'] = $type;
	$datad['gid'] = $gid;
	//$datad = json_encode($datad);
	
	$url = 'http://50ww.kanfu8.com/index/Index/getperform.html';
	//asc从小到大，desc从大到小
	$result=$db->query("SELECT * FROM 50ww order by id asc");
	$datas = array();
	while($row = mysqli_fetch_assoc($result)) {
		$datas[] = $row;
    }
	foreach($datas as $key => $value){
		$keys = $value['key'];
		$data = https_request_duihuan($url,$datad,$keys);
		$data = json_decode($data,true);
		$sql = "UPDATE 50ww SET `duihuan`='".$data['msg']."' WHERE `key`= '".$keys."'";
		$result=$db->query($sql);
	}	
	var_dump('成功');
}


function https_request_duihuan($url, $jsonStr,$keys)
{
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);		
	curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($jsonStr));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			//'Accept: application/json',
			//'Content-Length: '. strlen(json_encode($jsonStr)),
			'Content-Type: application/x-www-form-urlencoded; charset=UTF-8',
			'Cookie: PHPSESSID='.$keys.';',
			'Host: 50ww.kanfu8.com',
			'Origin: http://50ww.kanfu8.com',
			'Referer: http://50ww.kanfu8.com/index/User/receive.html?id=96',
			'User-Agent: Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/86.0.4240.198 Safari/537.36',
			'X-Requested-With: XMLHttpRequest'
		)
	);
	$response = curl_exec($ch);
	//$httpCode = curl_getinfo($ch);
	//$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);
	//$response = json_decode($response,true);
	return $response;
}

function https_request_qiandao($url, $jsonStr)
{
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, FALSE);		
	//curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonStr);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Accept:application/json',
			'Content-Length:0',
			'Cookie:PHPSESSID='.$jsonStr.';',
			'Host:50ww.kanfu8.com',
			'Origin:http://50ww.kanfu8.com',
			'Referer:http://50ww.kanfu8.com/index/User/index.html',
			'User-Agent:Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/86.0.4240.198 Safari/537.36',
			'X-Requested-With:XMLHttpRequest'
		)
	);
	$response = curl_exec($ch);
	//$httpCode = curl_getinfo($ch);
	//$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);
	//$response = json_decode($response,true);
	return $response;
}

