<?php include "../inc/header.php";

$db = get_connection();


check_login();
if($_SESSION["m_user_type"] != "B") msg_back("기업 회원만 접근이 가능합니다.");



//if($_SESSION["m_bz_status"] != "A") msg_back("등록은 기업 인증 후 가능합니다.관리자에게 문의하여 주십시요.");

$c_idx = (array)escape_html( isset($_REQUEST['c_idx']) ? $_REQUEST['c_idx'] : '' );

//$upload_count = count($c_idx);
//if(!$upload_count) $upload_count = 1;

$subway_line = get_subway_line($db);

/*
$sql = "select distinct(line_num) from tb_area where del_yn = 'N' and area_code = 'train' ORDER by line_num ";
$stmt = $db->Prepare($sql);
$train_line = $db->GetAll($stmt, $param);
*/
$sql = "select distinct(line_num) from tb_area where del_yn = 'N' and area_code = 'train' ORDER by line_num ";
$train_line = $db->GetAll($sql);

$airport = get_airport($db, "airport");

if( !$c_idx[0] ){
	// 게시물
	$sql = "select c.*, ";
	
	//
	$sql.= " m.bz_nm, m.addr1, m.addr2, m.addr3, m.tel ";
	$sql.= " FROM tb_animal c ";
	
	//
	$sql.= " LEFT JOIN member m ON c.c_midx = m.idx ";
	
	  $sql.= "where c_idx in ('" . implode(',', $c_idx) . "')";
	//$sql.= " where c_idx in (".implode(",", $c_idx).") ";
	//$sql.= " where c_idx ";
	
	$car_data = $db->GetAll($sql);
} else {
	// 게시물
	$sql = "select c.*, ";
	
	//
	$sql.= " m.bz_nm, m.addr1, m.addr2, m.addr3, m.tel ";
	$sql.= " FROM tb_animal c ";
	
	//
	$sql.= " LEFT JOIN member m ON c.c_midx = m.idx ";
	

	$sql.= 'where c_idx in ("' . implode(",", $c_idx) . '")';

	//$sql.= " where c_idx in (".implode(",", $c_idx).") ";
	//$sql.= " where c_idx ";
	
	$car_data = $db->GetAll($sql);
}
$option = get_option($db); //옵션 목록
?>
<?php include "optionCtrl_include.php";?>


<?php $data["c_license_number"] = $_SESSION["m_license_number"]; ?>
<?php // $data["c_bz_nm"] == $_SESSION["m_user_id"] ?>

<?php isset($data['c_bz_nm']) ? $data['c_bz_nm'] : '' == $_SESSION["m_user_nick"] ?>
<?php isset($data['c_tel']) ? $data['c_tel'] : '' == $_SESSION["m_tel"] ?>
<?php isset($data['c_bz_number']) ? $data['c_bz_number'] : '' == $_SESSION["m_bz_number"] ?>

<?php // $data["c_type"] == $_SESSION["m_user_type"] ?>

<script type="text/javascript" src="<?= $_SERVER['DOCUMENT_ROOT'] ?>/js/registration.js"></script>
<script type="text/javascript" src="<?= $_SERVER['DOCUMENT_ROOT'] ?>/js/registration_adoption_multi.js"></script>



<html>
<body oncontextmenu="return false" onselectstart="return false" ondragstart="return false">
<div id="wrap">
    <!-- GNB -->
    <?php include "../inc/registration_gnb.php"; ?>
    <!-- //GNB -->
	
    <div>
        <div class="contents_area">
			<!--
			<span class="mt30 my_sub_title relative">분양등록</span>
			-->
            <!-- 본문 -->
            <div class="contents">

				<form name="frm" id="frm" method="post" enctype="multipart/form-data">
				<input type="hidden" name="SqlType" value="adoption_insert">
				<!--
				<input type="hidden" name="upload_count" id="upload_count" value="<?=$upload_count?>"/>
				-->
				<?php for($f = 0 ; $f < 1 ; $f++){ ?>
				<input type="hidden" name="insert_type" value="<?=( isset($car_data[$f]) ? $car_data[$f] : '' )?"update":"insert"?>" />
				<input type="hidden" name="c_idx" value="<?= isset($car_data[$f]["c_idx"]) ? $car_data[$f]["c_idx"] : '' ?>" />
				<table class="ragistration" id="registform<?=$f?>" style="margin-top:0px !important;<?=($f == 0 || $car_data[$f])?"":"display:none;"?> table-layout: fixed;" >
					<caption>분양등록폼</caption>
					<colgroup>
					<col width="82px;"/>
					<col width="*"/>
					</colgroup>
					
					
						<tr style="border-bottom:2.5px solid #cccccc;">
							<td colspan='2' style="padding-top:30px; padding-left:3px;">
								<span style="font-size:17px; font-weight:500;">등록정보</span>
							</td>
						</tr>

						
						<?php if( $CONFIG["member"]["user_type"]=='B' ){ ?>
						<tr>
							<th>업체명</th>
							<td>
								<input type="text" readonly="readonly" maxlength="10" style="width:130px;padding:5px;" id="c_bz_nm" name="c_bz_nm<?=$f?>" value="<?=isset($car_data['c_bz_nm']) ? $car_data['c_bz_nm']:$_SESSION["m_bz_nm"]?>" >
							</td>
						</tr>
						<!--
						<tr>
							<th>사업자번호</th>
							<td>
								<input type="text" class="bizhyphen_insert" maxlength="10" style="width:170px;padding:5px;" name="c_bz_number<?=$f?>" id="c_bz_number" value="<?=$car_data[$f]["c_bz_number"]?$car_data[$f]["c_bz_number"]:$_SESSION["m_bz_number"];?>" >
							</td>
						</tr>
						<script>
							$(document).on("keyup", ".bizhyphen_insert", function() { $(this).val( $(this).val().replace(/-/g, "").replace(/(\d{3})(\d{2})(\d{5})/g, '$1-$2-$3').replace("--", "-") ); });
						</script>
						-->
						
						
						<?php } else { ?>
						<tr>
							<th><span style="white-space:nowrap;">등록인(닉네임)</span></th>
							<td>
								<input type="text" readonly="readonly" maxlength="10" style="width:50%; padding:5px;" id="c_bz_nm" name="c_bz_nm<?=$f?>" value="<?=$car_data[$f]["c_bz_nm"]?$car_data[$f]["c_bz_nm"]:$_SESSION["m_user_nick"];?>" >
								<input type="hidden" readonly="readonly" maxlength="2" style="width:10px;padding:5px;" id="c_type" name="c_type<?=$f?>" value="업체분양" >
							</td>
						</tr>	
						<?php } ?>
						
						<tr>
							<th>연락처</th>
							<td>
								<input type="text" name="c_tel<?=$f?>" id="c_tel" maxlength="20" class="tel_hyphen_insert" value="<?=isset($car_data[$f]["c_tel"]) ? $car_data[$f]["c_tel"] : $_SESSION["m_tel"];?>" style="width:50%; padding:5px;" >
							</td>
						</tr>
						<script>
							$(document).on("keyup", ".tel_hyphen_insert", function() { $(this).val( $(this).val().replace(/[^0-9]/g, "").replace(/(^02|^0505|^1[0-9]{3}|^0[0-9]{2})([0-9]+)?([0-9]{4})$/,"$1-$2-$3").replace("--", "-") ); });
						</script>
						
						
						<tr>
							<th>이메일</th>
							<td>
								<input type="text" readonly="readonly" id="c_email" name="c_email<?=$f?>" autocomplete="off" value="<?=isset($car_data['c_email']) ? $car_data['c_email']:$_SESSION["m_email"]?>" style="width:50%; padding:5px;">
							</td>
						</tr>
						
						
						
					
					
						<?php if( $CONFIG["member"]["user_type"]=='B' ){ ?>
							<tr style="border-bottom:2.5px solid #cccccc;">
								<td colspan='2' style="padding-top:30px;">
									<span style="font-size:17px; font-weight:500;">분양지역</span>
								</td>
							</tr>
						<?php } else { ?>
							<tr style="border-bottom:2.5px solid #cccccc;">
								<td colspan='2' style="padding-top:30px;">
									<span style="font-size:17px; font-weight:500;">지역입력</span>
								</td>
							</tr>
						<?php } ?>
					


						<!--s:지역선택-->
						<tr>
						<th><span style="white-space:nowrap;">주소</span></th>
							<td>
								<p style="padding:1px;"></p>
								
								<?php if (isset($car_data[$f]["c_addr1"]) ? $car_data[$f]["c_addr1"] : '') { //수정 시(데이터 있을 때)?>
									<p>
										<input type="text" name="zip1" id="zip1" readonly="readonly"  value="<?=$car_data[$f]["zip1"]?$car_data[$f]["zip1"]:'';?>" style="width:80px;padding:7px;" title="우편번호"/>
										<a href="javascript:find_postcode('<?=$f?>');">
											<span style="display:inline-block; margin-top:1px; padding:4.5px 10px; font-size:12px;text-align:center; border:2px solid #EBEEF3; background-color:#42372C;">
												<span style="color:#fdfdfd; font-size:12.5px; font-weight:400;">주소검색</span>
											</span>
										</a>
										
										<div style="margin:5px 0; display:none;">
											<input type="text" name="c_addr1" id="c_addr1" value="<?= $car_data[$f]["c_addr1"]?$car_data[$f]["c_addr1"]:$_SESSION["m_addr1"]; ?>" style="width:90px;padding:5px;" readonly="readonly"/> <i class="fas fa-angle-right" style="color:#42372C;"></i>
											<input type="text" name="c_addr2" id="c_addr2" value="<?= $car_data[$f]["c_addr2"]?$car_data[$f]["c_addr2"]:$_SESSION["m_addr2"]; ?>" style="width:90px;padding:5px;" readonly="readonly"/> <i class="fas fa-angle-right" style="color:#42372C;"></i>
											<input type="text" name="c_addr3" id="c_addr3" value="<?= $car_data[$f]["c_addr3"]?$car_data[$f]["c_addr3"]:$_SESSION["m_addr3"]; ?>" style="width:90px;padding:5px;" readonly="readonly"/>
										</div>
									</p>
									<input type="text" name="c_addr_full1" id="c_addr_full1" style="width:93%; padding:5px 0;" value="<?= $car_data[$f]["c_addr_full1"]?$car_data[$f]["c_addr_full1"]:$_SESSION["m_addr4"]; ?>" readonly >
									<!--
									<input type="text" name="c_addr_full2" id="c_addr_full2" style="width:93%;padding:5px 0;" value="<?= $car_data[$f]["c_addr_full2"]?$car_data[$f]["c_addr_full2"]:$_SESSION["m_addr5"]; ?>" readonly >
									-->
									<input type="text" name="c_addr6" id="c_addr6" style="width:92%;padding:5px 0;" maxlength="80" placeholder="상세주소 입력"  value="<?= $car_data[$f]["c_addr6"]?$car_data[$f]["c_addr6"]:$_SESSION["m_addr6"]; ?>" >
								<?php }else { ?>
									<p>
										<input type="text" name="zip1" id="zip1" readonly="readonly" maxlength="6" value="<?=isset($car_data[$f]["zip1"]) ? $car_data[$f]["zip1"] : ''?>" style="width:80px;padding:7px;" title="우편번호"/>
										<a href="javascript:find_postcode('<?=$f?>');">
											<span style="display:inline-block; margin-top:1px; padding:4.5px 10px; font-size:12px;text-align:center; border:2px solid #EBEEF3; background-color:#42372C;">
												<span style="color:#fdfdfd; font-size:12.5px; font-weight:400;">주소검색</span>
											</span>
										</a>
										
										<div style="margin:5px 0; display:none;">
											<input type="text" name="c_addr1" id="c_addr1" value="<?= $car_data[$f]["c_addr1"]?$car_data[$f]["c_addr1"]:$_SESSION["m_addr1"]; ?>" style="width:90px;padding:5px;" readonly="readonly"/> <i class="fas fa-angle-right" style="color:#42372C;"></i>
											<input type="text" name="c_addr2" id="c_addr2" value="<?= $car_data[$f]["c_addr2"]?$car_data[$f]["c_addr2"]:$_SESSION["m_addr2"]; ?>" style="width:90px;padding:5px;" readonly="readonly"/> <i class="fas fa-angle-right" style="color:#42372C;"></i>
											<input type="text" name="c_addr3" id="c_addr3" value="<?= $car_data[$f]["c_addr3"]?$car_data[$f]["c_addr3"]:$_SESSION["m_addr3"]; ?>" style="width:90px;padding:5px;" readonly="readonly"/>
										</div>
									</p>
									<input type="text" name="c_addr_full1" id="c_addr_full1" style="width:92%;padding:5px 0;" value="<?=isset($car_data['c_addr_full1']) ? $car_data['c_addr_full1']:$_SESSION["m_addr4"]?>" readonly >
									<!--
									<input type="text" name="c_addr_full2" id="c_addr_full2" style="width:92%;padding:5px 0;" value="<?=isset($car_data['c_addr_full2']) ? $car_data['c_addr_full2']:$_SESSION["m_addr5"]?>" readonly >
									-->
									<input type="text" name="c_addr6" id="c_addr6" style="width:92%;padding:5px 0;" maxlength="80" placeholder="상세주소 입력"  value="<?=isset($car_data['c_addr6']) ? $car_data['c_addr6']:$_SESSION["m_addr6"]?>" >
								<?php } ?>
							</td>
						</tr>
						
						
						<tr>
							<th><span style="white-space:nowrap;">지하철</span></th>
							<td>
								<?php
									if ( isset($car_data[$f]["c_subway_line"]) ? $car_data[$f]["c_subway_line"] : '' ) {
										$c_subway_line_arr = explode(",", $car_data[$f]["c_subway_line"]);
									} else if ($_SESSION["m_bz_subway_line"]) {
										$c_subway_line_arr = explode(",", $_SESSION["m_bz_subway_line"]);
									}
									$sql = "select * from tb_area where addr1 = ? AND line_num = ? AND  del_yn = 'N' order by station_nm ";
									$stmt = $db->Prepare($sql);
									
									if ($c_subway_line_arr[0]) {
										$line = explode("|@|", $c_subway_line_arr[0]);
										$arr1 = $db->GetAll($stmt, array($line[0], $line[1]));
									}
									/*
									if ($c_subway_line_arr[1]) {
										$line = explode("|@|", $c_subway_line_arr[1]);
										$arr2 = $db->GetAll($stmt, array($line[0], $line[1]));
									}
									*/
																		
									if (isset($car_data[$f]["c_subway"]) ? $car_data[$f]["c_subway"] : '') {
										//$line = explode("|@|", $c_subway_line_arr[3]);
										$c_subway_arr = explode(",", $car_data[$f]["c_subway"]);
									} else if ($_SESSION["m_bz_subway_line"]) {
										$c_subway_arr = explode(",", $_SESSION["m_bz_subway"]);
									}
								?>
								<p>
									<!--<span style="margin-right:5px; font-size:14px; font-weight:600; color:#353535;">1.</span>-->
									<select name="c_subway_line" class="area_search" style="width:46%;">
										<option value="">라인 검색</option>
										<?php foreach ($subway_line as $val) { ?>
											<option <?= is_selected($val["addr1"] . "|@|" . $val["line_num"], $c_subway_line_arr[0]) ?> value="<?= $val["addr1"] ?? '' ?>|@|<?= $val["line_num"] ?? '' ?>"><?= $val["addr1"] ?? '' ?> <?= $val["line_num"] ?? '' ?></option>
										<?php } ?>
									</select>
									<select name="c_subway" style="width:46%;">
										<option value="">역명 검색</option>
										<?php if ($arr1) { ?>
											<?php foreach ($arr1 as $val) { ?>
												<option <?= is_selected($val["station_nm"], $c_subway_arr[0]) ?> value="<?= $val["station_nm"] ?? '' ?>"><?= $val["station_nm"] ?? '' ?></option>
											<?php } ?>
										<?php } ?>
									</select>

									<!--
									<span style="margin-left:60px;">
										<span style="margin-right:5px; font-size:14px; font-weight:600; color:#353535;">2.</span>
										<select name="c_subway_line<?=$f?>[]" class="area_search" style="width:150px;">
											<option value="">라인 검색</option>
											<?php foreach ($subway_line as $val) { ?>
												<option <?= is_selected($val["addr1"] . "|@|" . $val["line_num"], $c_subway_line_arr[1]) ?> value="<?= $val["addr1"] ?? '' ?>|@|<?= $val["line_num"] ?? '' ?>"><?= $val["addr1"] ?? '' ?> <?= $val["line_num"] ?? '' ?></option>
											<?php } ?>
										</select>
										<select name="c_subway<?=$f?>[]" style="width:150px;">
											<option value="">역명 검색</option>
											<?php if ($arr2) { ?>
												<?php foreach ($arr2 as $val) { ?>
													<option <?= is_selected($val["station_nm"], $c_subway_arr[1]) ?> value="<?= $val["station_nm"] ?? '' ?>"><?= $val["station_nm"] ?? '' ?></option>
												<?php } ?>
											<?php } ?>
										</select>
									</span>
									-->
								</p>
							</td>
						</tr>
						<tr>
							<th><span style="white-space:nowrap;">KTX역</span></th>
							<td>
								<p>
									<?php
										if (isset($car_data[$f]["c_area_line"]) ? $car_data[$f]["c_area_line"] : '') {
											$c_area_line_arr = explode(",", $car_data[$f]["c_area_line"]);
										} else if ($_SESSION["m_bz_area_line"]) {
											$c_area_line_arr = explode(",", $_SESSION["m_bz_area_line"]);
										}
										if ($c_area_line_arr[0]) {
											$sql = "select * from tb_area where line_num = ? and del_yn = 'N' order by station_nm ";
											$stmt = $db->Prepare($sql);
											$arr1 = $db->GetAll($stmt, array($c_area_line_arr[0]));
										}
										/*
										if ($c_area_line_arr[1]) {
											$sql = "select * from tb_area where line_num = ? and del_yn = 'N' order by station_nm ";
											$stmt = $db->Prepare($sql);
											$arr2 = $db->GetAll($stmt, array($c_area_line_arr[1]));
										}
										*/
									?>
									<!--<span style="margin-right:5px; font-size:14px; font-weight:600; color:#353535;">1.</span>-->
									<select name="c_area_line" class="area_search" style="width:46%;">
										<option value="">라인 검색</option>
										<?php foreach ($train_line as $val) { ?>
											<option <?= is_selected($val["line_num"], $c_area_line_arr[0]) ?> value="<?= $val["line_num"] ?? '' ?>"><?= $val["line_num"] ?? '' ?></option>
										<?php } ?>
									</select>
									<?php
										if (isset($car_data[$f]["c_ktx"]) ? $car_data[$f]["c_ktx"] : '') {
											$c_ktx_arr = explode(",", $car_data[$f]["c_ktx"]);
										} else if ($_SESSION["m_bz_area_line"]){
											$c_ktx_arr = explode(",", $_SESSION["m_bz_ktx"]);
										}
									?>
									<select name="c_ktx" style="width:46%;">
										<option value="">역명 검색</option>
										<?php if ($arr1) { ?>
											<?php foreach ($arr1 as $val) { ?>
												<option <?= is_selected($val["station_nm"], $c_ktx_arr[0]) ?> value="<?= $val["station_nm"] ?? '' ?>"><?= $val["station_nm"] ?? '' ?></option>
											<?php } ?>
										<?php } ?>
									</select>
								

									<!--
									<span style="margin-left:60px;">
										<span style="margin-right:5px; font-size:14px; font-weight:600; color:#353535;">2.</span>
											<select name="c_area_line<?=$f?>[]" class="area_search" style="width:150px;">
												<option value="">라인 검색</option>
												<?php foreach ($train_line as $val) { ?>
													<option <?= is_selected($val["line_num"], $c_area_line_arr[1]) ?> value="<?= $val["line_num"] ?? '' ?>"><?= $val["line_num"] ?? '' ?></option>
												<?php } ?>
											</select>
											<select name="c_ktx<?=$f?>[]" style="width:150px;">
												<option value="">역명 검색</option>
												<?php if ($arr2) { ?>
													<?php foreach ($arr2 as $val) { ?>
														<option <?= is_selected($val["station_nm"], $c_ktx_arr[1]) ?> value="<?= $val["station_nm"] ?? '' ?>"><?= $val["station_nm"] ?? '' ?></option>
													<?php } ?>
												<?php } ?>
											</select>
									</span>
									-->
								</p>
							</td>
						</tr>
						<tr>
							<th>공항</th>
							<td>
								<select name="c_airport" id="bz_airport" style="width:150px;">
									<option value="">공항검색</option>
									<?php
										$airport_selected = '';
										$airport_selected = $car_data[$f]["c_airport"]?$car_data[$f]["c_airport"]:$_SESSION["m_bz_airport"];
									?>
									<?php foreach ($airport as $val) { ?>
										<option <?= is_selected($val["station_nm"], $airport_selected) ?> value="<?= $val["station_nm"] ?? '' ?>"><?= $val["station_nm"] ?? '' ?></option>
									<?php } ?>
								</select>
							</td>
						</tr>
						<!--e:지역선택-->



						<tr style="border-bottom:2.5px solid #cccccc;">
							<td colspan='2' style="padding-top:70px; padding-left:3px;">
								<span style="font-size:17px; font-weight:500;">동물분양정보</span>
							</td>
						</tr>
						<tr>
							<th>동물선택</th>
							<td>  
								<select name="c_etcOp1" id="c_etcOp1_<?=$f?>" class="license_view_op1" onchange="getAnimalOp2(this.value,'<?=$f?>','');" >
									<?php if (isset($car_data[$f]["c_etcOp1"]) ? $car_data[$f]["c_etcOp1"] : '') { ?>
										<option <?=$car_data[$f]["c_etcOp1"]=="강아지"?"selected":"";?> value="강아지">강아지</option>
										<option <?=$car_data[$f]["c_etcOp1"]=="고양이"?"selected":"";?> value="고양이">고양이</option>
										<option <?=$car_data[$f]["c_etcOp1"]=="앵무새"?"selected":"";?> value="앵무새">앵무새</option>
										<option <?=$car_data[$f]["c_etcOp1"]=="파충류"?"selected":"";?> value="파충류">파충류/양서류/절지류</option>
										<option <?=$car_data[$f]["c_etcOp1"]=="기타"?"selected":"";?> value="기타">기타</option>
									<?php }else{ ?>
										<option value="">선택</option>
										<option <?=isset($car_data[$f]['c_etcOp1'])=="강아지"?"selected":""?> value="강아지">강아지</option>
										<option <?=isset($car_data[$f]['c_etcOp1'])=="고양이"?"selected":""?> value="고양이">고양이</option>
										<option <?=isset($car_data[$f]['c_etcOp1'])=="앵무새"?"selected":""?> value="앵무새">앵무새</option>
										<option <?=isset($car_data[$f]['c_etcOp1'])=="파충류"?"selected":""?> value="파충류">파충류/양서류/절지류</option>
										<option <?=isset($car_data[$f]['c_etcOp1'])=="기타"?"selected":""?> value="기타">기타</option>
									<?php } ?>
									<?php //foreach($brand as $idx => $val){ ?>
										<!--<option value="<?= $val["b_idx"] ?? '' ?>" <?=($car_data[$f]["ca_bidx"] == $val["b_idx"])?"selected='selected'":""?>><?= $val["b_name"] ?? '' ?></option>-->
									<?php //} ?>
								</select>
							</td>
						</tr>
						<tr>
							<th>종류</th>
							<td>
								<select name="c_etcOp2" id="c_etcOp2_<?=$f?>" class="license_view_op2" onchange="getAnimalOp3(this.value,'<?=$f?>','');" >
									<?php if (isset($car_data[$f]["c_etcOp1"]) ? $car_data[$f]["c_etcOp1"] : '') { ?>
										<option <?=$car_data[$f]["c_etcOp1"]?"selected":"";?> >
											<?=isset($car_data['c_etcOp2']) ? $car_data['c_etcOp2']:'';?>
										</option>
									<?php }else{ ?>
										<option value="">선택</option>
									<?php } ?>
								</select>
							</td>
						</tr>
						<tr class="typeArea<?=$f?>" style="display:none;" >
							<th>타입</th>
							<td>
								<select name="c_etcOp3_<?=$f?>" id="c_etcOp3_<?=$f?>" >
								</select>
<script type="text/javascript" src="/js/optionCtrl_adoption.js" ></script>
<script>
	//내용 수정 시 종류 선택load
	getAnimalOp2('<?=isset($car_data[$f]["c_etcOp1"]) ? $car_data[$f]["c_etcOp1"] : ''?>','<?=$f?>','<?=isset($car_data[$f]["c_etcOp2"]) ? $car_data[$f]["c_etcOp2"] : ''?>');
	getAnimalOp3('<?=isset($car_data[$f]["c_etcOp2"]) ? $car_data[$f]["c_etcOp2"] : ''?>','<?=$f?>','<?=isset($car_data[$f]["c_etcOp3"]) ? $car_data[$f]["c_etcOp3"] : ''?>');
</script>
							</td>
						</tr>	

						
						<tr class="radio_style">
							<th>성별구분</th>
							<td>
								<?php @$c_sexTran = ' ,'.$car_data[$f]["c_sex"].','; ?>
								<input type="radio" id="c_sex1" style="margin-right:2.5px;" name="c_sex[]" value="수컷" <?=strpos($c_sexTran, ",수컷,")?"checked":"";?> ><label for="c_sex1">수컷</label>
								<input type="radio" id="c_sex2" style="margin-right:2.5px;" name="c_sex[]" value="암컷" <?=strpos($c_sexTran, ",암컷,")?"checked":"";?> ><label for="c_sex2" class="ml">암컷</label>
								<input type="radio" id="c_sex3" style="margin-right:2.5px;" name="c_sex[]" value="수컷or암컷" <?=strpos($c_sexTran, ",수컷or암컷,")?"checked":"";?> ><label for="c_sex3" class="ml">암/수 모두</label>
							</td>
						</tr>
						
						<tr>
							<th>나이</th>
							<td>
								<select name="c_age1" id="c_age1_<?=$f?>" class="year_check" style="width:75px;">
									<option value="N">선택</option>
									<!--<option <?=@$car_data[$f]["c_age1"]=="0"?"selected":"";?> value="0">0</option>-->
									<option <?=@$car_data[$f]["c_age1"]=="1"?"selected":"";?> value="1">1</option>
									<option <?=@$car_data[$f]["c_age1"]=="2"?"selected":"";?> value="2">2</option>
									<option <?=@$car_data[$f]["c_age1"]=="3"?"selected":"";?> value="3">3</option>
									<option <?=@$car_data[$f]["c_age1"]=="4"?"selected":"";?> value="4">4</option>
									<option <?=@$car_data[$f]["c_age1"]=="5"?"selected":"";?> value="5">5</option>
									<option <?=@$car_data[$f]["c_age1"]=="6"?"selected":"";?> value="6">6</option>
									<option <?=@$car_data[$f]["c_age1"]=="7"?"selected":"";?> value="7">7</option>
									<option <?=@$car_data[$f]["c_age1"]=="8"?"selected":"";?> value="8">8</option>
									<option <?=@$car_data[$f]["c_age1"]=="9"?"selected":"";?> value="9">9</option>
									<option <?=@$car_data[$f]["c_age1"]=="10"?"selected":"";?> value="10">10</option>
									<option <?=@$car_data[$f]["c_age1"]=="11"?"selected":"";?> value="11">11</option>
									<option <?=@$car_data[$f]["c_age1"]=="12"?"selected":"";?> value="12">12</option>
									<option <?=@$car_data[$f]["c_age1"]=="13"?"selected":"";?> value="13">13</option>
									<option <?=@$car_data[$f]["c_age1"]=="14"?"selected":"";?> value="14">14</option>
									<option <?=@$car_data[$f]["c_age1"]=="15"?"selected":"";?> value="15">15</option>
									<option <?=@$car_data[$f]["c_age1"]=="16"?"selected":"";?> value="16">16</option>
									<option <?=@$car_data[$f]["c_age1"]=="17"?"selected":"";?> value="17">17</option>
									<option <?=@$car_data[$f]["c_age1"]=="18"?"selected":"";?> value="18">18</option>
									<option <?=@$car_data[$f]["c_age1"]=="19"?"selected":"";?> value="19">19</option>
									<option <?=@$car_data[$f]["c_age1"]=="20년이상"?"selected":"";?> value="20년이상">20년이상</option>
								</select> <span id="year_text_show">년</span>
								
								<select name="c_age2" id="c_age2_<?=$f?>" class="age_check" style="width:75px; margin-left:15px;">
									<option value="">선택</option>
									<!--<option <?=$car_data[$f]["c_age2"]=="0"?"selected":"";?> value="0">0</option>-->
									<option <?=@$car_data[$f]["c_age2"]=="1"?"selected":"";?> value="1">1</option>
									<option <?=@$car_data[$f]["c_age2"]=="2"?"selected":"";?> value="2">2</option>
									<option <?=@$car_data[$f]["c_age2"]=="3"?"selected":"";?> value="3">3</option>
									<option <?=@$car_data[$f]["c_age2"]=="4"?"selected":"";?> value="4">4</option>
									<option <?=@$car_data[$f]["c_age2"]=="5"?"selected":"";?> value="5">5</option>
									<option <?=@$car_data[$f]["c_age2"]=="6"?"selected":"";?> value="6">6</option>
									<option <?=@$car_data[$f]["c_age2"]=="7"?"selected":"";?> value="7">7</option>
									<option <?=@$car_data[$f]["c_age2"]=="8"?"selected":"";?> value="8">8</option>
									<option <?=@$car_data[$f]["c_age2"]=="9"?"selected":"";?> value="9">9</option>
									<option <?=@$car_data[$f]["c_age2"]=="10"?"selected":"";?> value="10">10</option>
									<option <?=@$car_data[$f]["c_age2"]=="11"?"selected":"";?> value="11">11</option>
									<option <?=@$car_data[$f]["c_age2"]=="12"?"selected":"";?> value="12">12</option>
								</select> 개월
								
								
								<script>
								$(document).ready(function() {
									$('.year_check').change(function() { //20년 이상 클릭 시 month 비활성화
										var checkYear20 = $('.year_check option:selected').val(); //연도 체크
										//var value_checkMonth = $('.age_check option:selected').val(); //개월 수 체크

										if ( checkYear20 == '20년이상' ) {
											$(".age_check").attr("disabled", true);
											$('#year_text_show').hide();
										} else {
										    $(".age_check").removeAttr("disabled");
											$('#year_text_show').show();
										}
									}); 
									
									
									/*정보수정시*/
									var checkYear20 = $('.year_check option:selected').val(); //연도 체크
									//var value_checkMonth = $('.age_check option:selected').val(); //개월 수 체크

									if ( checkYear20 == '20년이상' ) {
										$(".age_check").attr("disabled", true);
										$('#year_text_show').hide();
									} else {
										$(".age_check").removeAttr("disabled");
										$('#year_text_show').show();
									}
								});
								</script>
								

								<script>
								$(document).ready(function() {
									$('.year_check, .age_check, .license_view_op1').change(function() {
										var animal_opCheck = $('.license_view_op1 option:selected').val(); //동물 종류 체크
										var value_checkYear = $('.year_check option:selected').val(); //연도 체크
										var value_checkMonth = $('.age_check option:selected').val(); //개월 수 체크

										if ( animal_opCheck=='강아지' && value_checkYear == 'N' && value_checkMonth == '1' ) {
											$('.ageCheck_dogview').show(); //강아지경고문구show
											$('.ageCheck_catview').hide(); //고양이경고문구hide
											$('.ageCheck_submit').hide(); //등록버튼hide
										} else if ( animal_opCheck=='고양이' && value_checkYear == 'N' && value_checkMonth == '1' ) {
											$('.ageCheck_catview').show(); //고양이경고문구show
											$('.ageCheck_dogview').hide(); //강아지경고문구hide
											$('.ageCheck_submit').hide(); //등록버튼hide
										} else {
										    $('.ageCheck_submit').show(); //등록버튼show
											$('.ageCheck_dogview').hide(); //경고문구show
											$('.ageCheck_catview').hide(); //경고문구show
										}
									}); 
								});
								</script>
								
		

								<!--<span style="color:red;">※동물보호법상 2개월 이하의 동물은 분양하실 수 없습니다(동물보호법 제 36조 영업자의 준수사항)</span>-->
								<div class="ageCheck_dogview" style="color:red; display:none;">※동물보호법상 2개월 미만의 강아지는 분양하실 수 없습니다</div>
								<div class="ageCheck_catview" style="color:red; display:none;">※동물보호법상 2개월 미만의 고양이는 분양하실 수 없습니다</div>
							</td>
						</tr>
						<!--
						<tr>
							<th>기타옵션</th>
							<td>
								<?php $c_optionsTran = ' ,'.$car_data[$f]["c_options"].','; ?>
								<label><input type="checkbox" name="c_24hour<?=$f?>" value="Y" <?=is_checked($car_data[$f]["c_24hour"], "Y")?> />&nbsp;24시간</label>
								<label class="ml"><input type="checkbox" name="c_options<?=$f?>[]" value="365일" <?=strpos($c_optionsTran, ",365일,")?"checked":"";?> >&nbsp;365일</label>
								<label class="ml"><input type="checkbox" name="c_options<?=$f?>[]" value="당일배차" <?=strpos($c_optionsTran, ",당일배차,")?"checked":"";?> >&nbsp;당일배차</label>
								<label class="ml"><input type="checkbox" name="c_options<?=$f?>[]" value="전국배차" <?=strpos($c_optionsTran, ",전국배차,")?"checked":"";?> >&nbsp;전국배차</label>
							</td>
						</tr>
						-->


						<!--
						<tr>
							<th><span style= "font-size:14px;">차량명</span></th>
							<td>
								<input type="text" name="c_name<?=$f?>" id="c_name<?=$f?>" value="<?=$car_data[$f]["c_name"]?>" class="text"/>
							</td>
						</tr>
						<tr>
							<th><span style= "font-size:14px;">배기량</span></th>
							<td>
								<label><input type="radio" name="c_size<?=$f?>" <?=is_checked($car_data[$f]["c_size"], "125cc미만")?> value="125cc미만"/>&nbsp;125cc미만</label>&nbsp;&nbsp;&nbsp;
								<label><input type="radio" name="c_size<?=$f?>" <?=is_checked($car_data[$f]["c_size"], "125cc이상")?> value="125cc이상"/>&nbsp;125cc이상</label>
							</td>
						</tr>
						-->
						<script type="text/javascript">
							$(function(){
								$(".c_consult_adoption").change(function(){
									if($(".c_consult_adoption").prop("checked")){
										//$("#c_adoption_price1").attr("readonly", true);
										$("#c_adoption_price_check").attr('style', "visibility : hidden"); 
										$("#c_adoption_price1").val(888888888);
										//$("#c_adoption_price1").css("background-color", '#E8E8E8');
									}else{
										//$("#c_adoption_price1").attr("readonly", false);
										$("#c_adoption_price1").attr('style', "visibility : display");
										$("#c_adoption_price1").val(null);
										$("#c_adoption_price1").css("background-color", '#fff');
										$('#c_adoption_price1').css('width', '100px');
									}
								});
							});

							$(function(){
								$(".c_free_price").change(function(){
									if($(".c_free_price").prop("checked")){
										//$("#c_price2").attr("readonly", true);
										$("#price2_check").attr('style', "visibility : hidden"); 
										$("#c_price2").val(777777777);
										//$("#c_price2").css("background-color", '#E8E8E8');
									}else{
										//$("#c_price2").attr("readonly", false);
										$("#c_price2").attr('style', "visibility : hidden");
										$("#c_price2").val(null);
										$("#c_price2").css("background-color", '#fff');
										$('#c_price2').css('width', '1px');
									}
								});
							});
							</script>
							<script>
							function checked_false1(obj) {
							   $(".c_consult_adoption").prop("checked", $(obj).prop("checked") );
							}

							function checked_false2(obj) {
							   $(".c_free_price").prop("checked", $(obj).prop("checked") );
							}

							</script>
						
						<?php if($_SESSION["m_user_type"] == "B") {?>
							<tr class="checkbox_style" id="wish_price">
								<th>희망가격</th>
								<td>
									<label id="c_adoption_price_check"><input type="text" maxlength="4" style="width:100px;" onchange="checked_false1(this)" onkeydown="return onlyNumber(event)" onkeyup="removeChar(event)" name="c_adoption_price1" id="c_adoption_price1" value="<?=isset($car_data[$f]["c_adoption_price1"]) ? $car_data[$f]["c_adoption_price1"] : ''?>" class="text"/>&nbsp;만원</label>
									(&nbsp;<input type="checkbox" name="c_consult_adoption" class="c_consult_adoption" id="c_consult_adoption" value="상담" <?=is_checked(isset($car_data[$f]["c_consult_adoption"]) ? $car_data[$f]["c_consult_adoption"] : '', "상담")?> />&nbsp;<label for="c_consult_adoption">상담</label>&nbsp;)
								</td>
							</tr>
						<?php } else { ?>
							<tr class="checkbox_style">
								<th>희망가격</th>
								<td>
									<label id="price2_check"><input type="hidden" style="width:1px;" onchange="checked_false2(this)" onkeydown="return onlyNumber(event)" onkeyup="removeChar(event)" name="c_price2" id="c_price2" value="<?=isset($car_data[$f]["c_price2"]) ? $car_data[$f]["c_price2"] : ''?>" class="text"/></label>
									<span style="margin-left:-3px;">
										<input type="checkbox" name="c_free_price" class="c_free_price" id="c_free_price" value="무료분양" <?=is_checked(isset($car_data[$f]["c_free_price"]) ? $car_data[$f]["c_free_price"] : '', "무료분양")?> />&nbsp;<label for="c_free_price">무료분양</label>
									</span>
								</td>
							</tr>
						<?php } ?>

						
						<script type="text/javascript">
						$(function(){
						if($("#c_consult_adoption").is(":checked") == true){
							$("#c_adoption_price_check").attr('style', "display : none"); 
						}
						});
						
						$('#c_consult_adoption').click(function(){
							$('#c_adoption_price_check').attr('style', "visibility : display");
						});
						</script>
						
<!--						
						<script type="text/javascript">
						/*
						$(function(){
						if($("#c_consult_price2").is(":checked") == true){
							$("#price2_check").attr('style', "display : none"); 
						}
						});
						
						$('#c_consult_price2').click(function(){
							$('#price2_check').attr('style', "visibility : display");
						});
						*/
						</script>
-->						
						
						
						
<script>
function onlyNumber(event){
    event = event || window.event;
    var keyID = (event.which) ? event.which : event.keyCode;
    if ( (keyID >= 48 && keyID <= 57) || (keyID >= 96 && keyID <= 105) || keyID == 8 || keyID == 46 || keyID == 37 || keyID == 39 ) 
        return;
    else
        return false;
}
 
function removeChar(event) {
    event = event || window.event;
    var keyID = (event.which) ? event.which : event.keyCode;
    if ( keyID == 8 || keyID == 46 || keyID == 37 || keyID == 39 ) 
        return;
    else
        event.target.value = event.target.value.replace(/[^0-9]/g, "");
}
</script>						
						
						

<script type="text/javascript">
  function validate(element,min,max) {              
         var len = element.value.length ;
       if ((len<min)||(len>max)) {
               alert(min + '자 이상 ' + max + '자 이하로 입력해야 합니다' ) ;
               element.style.borderColor="#FF0000";
               // 입력 필드의 경계선을 빨강으로 설정함
               element.focus();
               // 입력 필드로 포커스를 이동
       } 
        else  {
               element.style.borderColor="#ffffff";
               // 입력 필드의 경계선을 흰색으로 설정
      }
} 
</script>					
					
					
						<?php if( $_SESSION["m_user_type"] == "B" ) {?>
							<?php // if( @$car_data[$f]["c_etcOp1"] == "" || @$car_data[$f]["c_etcOp1"] == "강아지" || @$car_data[$f]["c_etcOp1"] == "고양이" || @$car_data[$f]["c_etcOp2"] == "햄스터" || @$car_data[$f]["c_etcOp2"] == "페럿" || @$car_data[$f]["c_etcOp2"] == "토끼" || @$car_data[$f]["c_etcOp2"] == "기니피그" ){?>
								<tr class="sales_licence_number">
									<th>판매등록번호<br>(허가번호)</th>
									<td>
										<input type="text" class="hyphen_insert" id="c_license_number" name="c_license_number" maxlength="21" style="width:170px;padding:5px;" onkeydown="return onlyNumber(event)" onkeyup="removeChar(event)"  value="<?=isset($car_data[$f]["c_license_number"]) ? $car_data[$f]["c_license_number"] : $_SESSION["m_license_number"];?>" >
									</td>
								</tr>
							<?php // } ?>
						<?php } ?>
						
						
						<script>
							<!--판매등록번호(허가번호) 하이픈입력-->
							$(document).on("keyup", ".hyphen_insert", function() { $(this).val( $(this).val().replace(/-/g, "").replace(/(\d{7})(\d{4})(\d{3})(\d{4})/g, '$1-$2-$3-$4').replace("--", "-") ); });
						</script>
						

						
						<script>
						$(document).ready(function() {
							// 이벤트 핸들러 등록
							$(document).on('change input', '.license_view_op1, .license_view_op2', function() {
								updateSalesLicenseDisplay();
							});

							// 페이지 로드 시 초기 실행
							updateSalesLicenseDisplay();

							// 페이지 수정 시에도 초기 실행
							$(window).on('load input', function() {
								updateSalesLicenseDisplay();
							});

							// 페이지 수정 시에도 지속적으로 모니터링
							$(document).on('input', function() {
								updateSalesLicenseDisplay();
							});
						});

						function updateSalesLicenseDisplay() {
							var op1Value = $('.license_view_op1 option:selected').val();
							var op2Value = $('.license_view_op2 option:selected').val();
							var salesLicenseNumber = $('.sales_licence_number');

							// 필요한 조건에 따라 표시 여부 업데이트
							if ((op1Value === '강아지' || op1Value === '고양이') || (op2Value === '햄스터' || op2Value === '페럿' || op2Value === '토끼' || op2Value === '기니피그')) {
								salesLicenseNumber.css('display', 'block'); // 표시
							} else {
								salesLicenseNumber.css('display', 'none'); // 숨김
							}
						}
						</script>
						
						
						<!--
						<?php $c_image = isset($car_data[$f]["c_image"]) ? $car_data[$f]["c_image"] : false;?>
						<tr>
							<th><span style= "font-size:14px;">사진등록</span></th>
							<td>
								<?php if($car_data[$f]["c_image"]){?>
									<img src="/thumb.php?size=200x200&trim=1&zoom=1&crop=1&ignore=0&src=./upload/member_upload/<?=$car_data[$f]["c_image"]?>" style="width:200px;height:200px;"/>
									<input type="hidden" name="c_image_org" value="<?= $c_image ?? '' ?>"/>
									<br>
								<?php }?>
								<input type="file" name="c_image" />
							</td>
						</tr>
						-->
						
						<!--
						<tr>
							<th></th>
							<td>
								<input type="text" class="oneline_count" maxlength="25"  name="c_oneline_ad" id="c_oneline_ad<?=$f?>" value="<?=isset($car_data[$f]["c_oneline_ad"]) ? $car_data[$f]["c_oneline_ad"] : ''?>" style="width:500px;padding:5px;" >
								<span style="color:#aaa;" id="oneline_counter">검색결과 리스트에 노출됩니다.</span>
							</td>
						</tr>
						-->
			

							
						<script>
						//입력되어있는 글자수 카운트
						var content = document.getElementById('c_oneline_ad<?=$f?>'); 
						var count = content.value.length; //문자수

						document.getElementById("oneline_counter").innerHTML = "(" + count + " / 최대 25자)";
						//oneline_counter.innerHTML = "(" + count + " / 최대 25자)";



						//글자 수 체크
						$('.oneline_count').keyup(function (e){
							var content = $(this).val();
							$('#oneline_counter').html("("+content.length+" / 최대 25자)"); //글자수 실시간 카운팅

							if (content.length > 25){
								//alert("최대 25자까지 입력 가능합니다.");
								$(this).val(content.substring(0, 25));
								$('#oneline_counter').html("(0 / 최대 25자)");
							}
						});
						</script>


						
						
						<style>
						input::placeholder {
							font-weight: bold;
							font-size:1.4em;
							/* 다른 스타일 속성도 추가할 수 있습니다. */
						}
						</style>
						
						<tr>
							<td colspan='2' style="padding-top:70px; padding-left:3px;">
								<span style="font-size:17px; font-weight:500;">본문내용</span>
							</td>
						</tr>
						<tr>
							<td colspan='2'>
								<input type="text" name="c_title" id="c_title" class="title_count" maxlength="35"  value="<?=isset($car_data[$f]["c_title"]) ? $car_data[$f]["c_title"] : ''?>" style="border-top:1px solid #cccccc; border-bottom:1px solid #cccccc; margin-top:-8px; width: calc(100% - 1.5px); padding:6px 0;" title="제목" placeholder="제목 (35자)" />
								<span style="color:#aaa;" id="counter">(0 / 최대 35자)</span>
								
								<!--유튜브주소 저장 후 썸네일 추출-->
								<?php $c_youtube_url = isset($car_data[$f]["c_youtube_url"]) ? $car_data[$f]["c_youtube_url"] : false;?>
								<input type="" name="c_youtube_url" id="c_youtube_url<?=$f?>" style="width:100px;" value="<?=isset($car_data[$f]["c_youtube_url"]) ? $car_data[$f]["c_youtube_url"] : ''?>">
							</td>
							

							<script>
							//입력되어있는 글자수 카운트
							var content = document.getElementById('c_title'); 
							var count = content.value.length; //문자수

							document.getElementById("counter").innerHTML = "(" + count + " / 최대 35자)";
							//counter.innerHTML = "(" + count + " / 최대 35자)";



							//글자 수 체크
							$('.title_count').keyup(function (e){
								var content = $(this).val();
								$('#counter').html("("+content.length+" / 최대 35자)"); //글자수 실시간 카운팅

								if (content.length > 35){
									//alert("최대 30자까지 입력 가능합니다.");
									$(this).val(content.substring(0, 35));
									$('#counter').html("(0 / 최대 35자)");
								}
							});

							
							
							//$(document).ready(function(){ $("#c_title").focus(); }); //접속 시 제목에 focus
							
							//에디터 불러올 시 스크롤 맨 위
							window.onload = function() {
								setTimeout (function () {
								scrollTo(0,0);
								}, 100);
							}
							</script>

							
							<!--제목입력 시 X버튼 안나오게 설정-->
							<style type="text/css">
								input::-ms-clear { display:none;}
							</style>
						</tr>
						<tr>
							<td colspan='2' class="bgth">
								<a class="btn_photo<?=$f?>" style="cursor:pointer;"><i class="far fa-image" style="color:#d74e4e; margin-right:2px;"></i>사진첨부</a>
								<a href="javascript:YoutubeRegist();" style="margin-left:2px;"><i class="fab fa-youtube" style="margin-left:20px; color:#d74e4e;"></i><span style="margin-left:2px;">Youtube링크</span></a>
								<a href="javascript:ContentRegist();"><i class="fas fa-sign-in-alt" style="margin-left:20px; color:#d74e4e;"></i><span style="margin-left:2px;">외부컨텐츠</span></a>
							</td>
						</tr>


						<script>
						$(function() {
						  $('.btn_photo0').on('click', function() {
							var iframe = $('.textview iframe');
							var btn = iframe.contents().find('.se2_photo');
							btn.trigger("click");
						  });
						});

						function YoutubeRegist() {
							window.open("/daumeditor/youtube_bz.html","", 'left='+(screen.availWidth-450)/2+',top='+(screen.availHeight-180)/2+', width=450px,height=180px,menubar=no,toolbar=no');
						}


						function ContentRegist() {
							window.open("/daumeditor/multimedia_bz.html","", 'left='+(screen.availWidth-450)/2+',top='+(screen.availHeight-320)/2+', width=450px,height=320px,menubar=no,toolbar=no');
						}
						</script>
						
						
						
						
						
						<tr>
							<td colspan='2' class="textview">
								<?php
									@$car_data[$f]["c_content"] = str_replace('http://animalnara.com','https://animalnara.com',$car_data[$f]["c_content"]);
									@$car_data[$f]["c_content"] = str_replace('http://www.animalnara.com','https://www.animalnara.com',$car_data[$f]["c_content"]);
								?>
								<textarea name="c_content" id="c_content<?=$f?>" rows="10" cols="80" style="width:100%; height:350px;">
									<?=isset($car_data[$f]["c_content"]) ? $car_data[$f]["c_content"] : ''?>
								</textarea>
							</td>
						</tr>
					</table>
<!--<script src="http://dmaps.daum.net/map_js_init/postcode.v2.js"></script>-->
<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>
<span id="guide" style="color:#999"></span>
<!---------------------------------------------------->
<!---------------------------------------------------->




<script>
    function find_postcode() {
        new daum.Postcode({
            oncomplete: function(data) {
                // 팝업에서 검색결과 항목을 클릭했을때 실행할 코드를 작성하는 부분.

                // 도로명 주소의 노출 규칙에 따라 주소를 조합한다.
                // 내려오는 변수가 값이 없는 경우엔 공백('')값을 가지므로, 이를 참고하여 분기 한다.
                var fullRoadAddr = data.roadAddress; // 도로명 주소 변수
                var extraRoadAddr = ''; // 도로명 조합형 주소 변수


                // 법정동명이 있을 경우 추가한다. (법정리는 제외)
                // 법정동의 경우 마지막 문자가 "동/로/가"로 끝난다.
                if(data.bname !== '' && /[동|로|가]$/g.test(data.bname)){
                    extraRoadAddr += data.bname;
                }

                // 건물명이 있고, 공동주택일 경우 추가한다.
                if(data.buildingName !== '' && data.apartment === 'Y'){
                   extraRoadAddr += (extraRoadAddr !== '' ? ', ' + data.buildingName : data.buildingName);
                }

                // 도로명, 지번 조합형 주소가 있을 경우, 괄호까지 추가한 최종 문자열을 만든다.
                if(extraRoadAddr !== ''){
                    extraRoadAddr = ' (' + extraRoadAddr + ')';
                }

                // 도로명, 지번 주소의 유무에 따라 해당 조합형 주소를 추가한다.
                if(fullRoadAddr !== ''){
                    fullRoadAddr += extraRoadAddr;
                }



                // 우편번호와 주소 정보를 해당 필드에 넣는다.
                document.getElementById('zip1').value = data.zonecode; //5자리 새우편번호 사용
                document.getElementById('c_addr_full1').value = fullRoadAddr; //도로명주소
				
				if(data.autoJibunAddress) {
					document.getElementById('c_addr_full2').value = data.autoJibunAddress; //지번주소(지번주소 안넣어지는 현상으로 auto 예상주소로 설정)
				} else {
					document.getElementById('c_addr_full2').value = data.jibunAddress; //지번주소
				}
				
				document.getElementById('c_addr1').value = data.sido; //시,도
				document.getElementById('c_addr2').value = data.sigungu; //구,군
				document.getElementById('c_addr3').value = data.bname; //동




                // 사용자가 '선택 안함'을 클릭한 경우, 예상 주소라는 표시를 해준다.
				/*
                if(data.autoRoadAddress) {
                    //예상되는 도로명 주소에 조합형 주소를 추가한다.
                    var expRoadAddr = data.autoRoadAddress + extraRoadAddr;
                    document.getElementById('guide').innerHTML = '(예상 도로명 주소 : ' + expRoadAddr + ')';
                } else if(data.autoJibunAddress) {
                    var expJibunAddr = data.autoJibunAddress;
                    document.getElementById('guide').innerHTML = '(예상 지번 주소 : ' + expJibunAddr + ')';
                } else {
                    document.getElementById('guide').innerHTML = '';
                }
				*/
            }
        }).open();
    }
</script>
					<?php } ?>
					</form>
					
					
					<!--
					<p class="mt10 mb10" style="float:left;">
						<a href="javascript:reduceform();"><img src="../img/mypage/btn_reduceform.gif" alt="삭제버튼" /></a>
					</p>
					<p class="btn_list mt10 mb10">
						<a href="javascript:addform();editorActi();"><img src="../img/mypage/btn_addform.gif" alt="추가버튼" /></a>
					</p>
					-->
					
					<div class="ageCheck_dogview" style="margin-top:20px; text-align:center; color:red; display:none;">※동물보호법상 2개월 미만의 강아지는 분양하실 수 없습니다</div>
					<div class="ageCheck_catview" style="margin-top:20px; text-align:center; color:red; display:none;">※동물보호법상 2개월 미만의 고양이는 분양하실 수 없습니다</div>

					
					<div class="ageCheck_submit" style="text-align:center;">
						<a href="javascript:;" onclick="validate_frm('adoption');">
							<span style=" margin:50px 0; display:inline-block; width:250px; height:50px; line-height:50px; cursor:pointer; text-align:center; border:2px solid #EBEEF3; background-color:#42372C; white-space:nowrap;">
								<span style="color:#fff; font-size:17px; font-weight:500;">
									<i class="fa-solid fa-check" style="font-size:17.5px; margin-right:2.5px;"></i>등록
								</span>
							</span>
						</a>
					</div>
					
					
					
					<?php // include "../inc/contents_banner.php"; ?>

					<!--하단배너-->
					<?php // include "../banner/footer_banner.php"; ?>
					<!--//하단배너-->
			</div>
			<!-- //본문 -->
		</div>
	</div>
	
	<!-- 푸터 -->
	<div class="footer">
	<?php include "../inc/footer.php"; ?>
	</div>
	<!-- //푸터 -->
</div>




<script>
/*
function onlyEnglish(event){
	$( 'input' ).on("blur keyup", function() {
		$(this).val( $(this).val().replace( /[\u3131-\u314e|\u314f-\u3163|\uac00-\ud7a3]/g, '' ) ); //한글입력방지
	});
}
*/

function onlyNumber(event){
    event = event || window.event;
    var keyID = (event.which) ? event.which : event.keyCode;
    if ( (keyID >= 48 && keyID <= 57) || (keyID >= 96 && keyID <= 105) || keyID == 8 || keyID == 46 || keyID == 37 || keyID == 39 ) 
        return;
    else
        return false;
}
 
function removeChar(event) {
    event = event || window.event;
    var keyID = (event.which) ? event.which : event.keyCode;
    if ( keyID == 8 || keyID == 46 || keyID == 37 || keyID == 39 ) 
        return;
    else
        event.target.value = event.target.value.replace(/[^0-9]/g, "");
}
</script>



<?php
	include_once (EDITOR_LIB);
	call_editor( true );
?>
	
<!-- s:에디터 영역 -->
<script src="/editor/config.js"></script>
<script type="text/javascript" src="/editor/js/service/HuskyEZCreator.js" charset="utf-8"></script>


<script type="text/javascript">
 //var oEditors = new Array(5);
 var oEditors = new Array(1);
 var oEditors1 = null;

 for (var i = 0; i < oEditors.length; i++){
  oEditors[i] = null;
 }

 function setEditor(n){
  nhn.husky.EZCreator.createInIFrame({
   oAppRef: oEditors[n],
   elPlaceHolder: 'c_content' + (n),
   //sSkinURI: "/se/SmartEditor2Skin.html",
   sSkinURI: g5_editor_url+"/SmartEditor2Skin.html",
   htParams : {
		bUseToolbar : true,				// 툴바 사용 여부 (true:사용/ false:사용하지 않음)
		bUseVerticalResizer : true,		// 입력창 크기 조절바 사용 여부 (true:사용/ false:사용하지 않음)
		bUseModeChanger : true,		// 모드 탭(Editor | HTML | TEXT) 사용 여부 (true:사용/ false:사용하지 않음)
		bSkipXssFilter : true,		// client-side xss filter 무시 여부 (true:사용하지 않음 / 그외:사용)
		//aAdditionalFontList : aAdditionalFontSet,		// 추가 글꼴 목록
		fOnBeforeUnload : function(){
			//alert("완료!");
		}
	}, //boolean
   
   fOnAppLoad:function(){
   	$('.textviewHeight iframe').css('width','100%').css('height','294px');
    $('.textviewHeight').css('display','table-row');

	
    editorActi(); //한 번에 여러개 등록form(추가버튼)
   	//$('#c_title0').focus();
   }
  });
 }

 $(function(){
  for (var i = 0; i < oEditors.length; i++) {
   if (oEditors[i] == null) {
    oEditors[i] = [];
    setEditor(i);
   }
  }

  $('form[name=frm]').submit(function(){
   for (var i = 0; i < oEditors.length; i++) {
    if (oEditors[i] != null) { oEditors[i][0].exec("UPDATE_CONTENTS_FIELD", []); }
   }
  });

 });
 
 

//한 번에 여러개 등록form(추가버튼)
 function editorActi(){
 		//oEditors[0].getById['oEdit-TCBOARD_jiib_WRITE_index1-comment_1'].exec('FOCUS');
 		//oEditors.getById['oEdit-TCBOARD_jiib_WRITE_index1-comment_1'].exec('REFRESH_WYSIWYG');
 		//oEditors[0][0].exec('REFRESH_WYSIWYG');
 		//oEditors[0][0].exec('FOCUS');
 		//oEditors[0][0].exec('SET_IR',['']);
 		

		for(i=0;i<1;i++){
 			oEditors[i][0].exec('CHANGE_EDITING_MODE',['WYSIWYG']);
			//oEditors[i][0].exec('FOCUS');
			//oEditors[i][0].exec('REFRESH_WYSIWYG');
			//oEditors[i][0].exec('SET_IR',['']);
 			//oEditors[i][0].exec('RESET_TOOLBAR'); //20200406 콘솔에러로 주석처리
 		}
 }
</script>
<!-- e:에디터 영역 -->

<script>
$('form[name=frm]').submit(function(){
	if (oEditors[i] != null) {
		oEditors.getById['c_content0'].exec('UPDATE_CONTENTS_FIELD', []);
	}
});
</script>
</body>
</html>