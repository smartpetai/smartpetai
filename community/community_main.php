<?php
$title_tag = 'AI기반 반려동물 맞춤형 플랫폼 서비스';
include $_SERVER['DOCUMENT_ROOT'] . '/mobile/ai/inc/header.php';

$board_code_arr = array("fashion", "myanimal", "dog", "cat", "parrot", "fish", "insect", "reptile", "bird", "animal", "plant", "nature");
$db = get_connection();


$title_1depth = '커뮤니티';

$stmt = $db->prepare($sql);
?>
						







<!--s:FOUC 깜빡임 현상 최하단 javascript css와 연계-->
<html lang="ko" class="no-js">
	<style>
	.no-js, #community_main_ul_list{display: none};
	</style>
	<script>
	(function(H){H.className=H.className.replace(/\bno-js\b/,'js')})(document.documentElement)
	</script>
<!--e:FOUC 깜빡임 현상 최하단 javascript css와 연계-->


<body>

<style>
.mList2 a:hover{text-decoration:none;color:#cf3a3a;} /*커뮤니티 인기글 리스트*/
</style>

	<!-- GNB -->
	<?php include "../inc/gnb.php"; ?>
	<!-- //GNB -->
	
		<div class="contents_area">
			<!-- 본문 -->
			<div class="contents" style="width:100%;">
				<table>
					<tr>
						<td valign=top>
							<h3 style="margin:6px 8px; font-size:16px; font-weight:700; height:25px; color:#000;">커뮤니티 인기글</h3>
							<div class="mTab4">
								<ul class="community_main_sort_list_tab" style="max-width:100%;">
									<li class="li_idx selected"><a href="javascript:;" onclick="left_list_show('idx');">등록순</a></li>
									<li class="li_recomm_count"><a href="javascript:;" onclick="left_list_show('recomm_count');">추천순</a></li>
									<li class="li_read_count"><a href="javascript:;" onclick="left_list_show('read_count');">조회순</a></li>
									<li class="li_c_count"><a href="javascript:;" onclick="left_list_show('c_count');">댓글순</a></li>
								</ul>
								<script type="text/javascript">
									function left_list_show(class_name) {
										$(".community_main_sort_list ul").hide();
										$(".community_main_sort_list .community_main_sort_list_" + class_name).show();
										$('.community_main_sort_list_tab li').removeClass('selected');
										$('.community_main_sort_list_tab .li_'+class_name).addClass('selected');
									}
									$(document).ready(function () {
										$(".search_btn_community a").click(function () {
											$(".search_btn_community a").removeClass("active");
											$(this).addClass("active");
										});
										
										left_list_show('idx');
									});
								</script> 
							</div>
							<div class="mList2" style="margin-left:0.5%; min-height:200px; ">
								<!-- 커뮤니티 인기글 리스트 -->
								<div class="community_main_sort_list" style="border-top-width:0px;margin-top:0px;" >
									<?php $countTab = 0;?>
									<?php foreach ($popularity_code_arr as $val) { ?>
										<?php $countTab++;?>
										<ul id="community_main_ul_list" class="community_main_sort_list_<?= $val ?? '' ?>">
												<?php $i = 0; ?>
												<?php while ($data = ${$val . "_rs"}->FetchRow()) { ?>
											
													<?php
														$sql = "SELECT count(*) FROM tb_comment WHERE c_board_idx = ? AND del_yn = 'N' ";
														$stmt = $db->Prepare($sql);
														$comment_count = $db->GetOne($stmt, array($data["idx"]));

														$board_code = $data["board_code"];
													?>
													
													<?php 
														//썸네일 초기화
														include $_SERVER['DOCUMENT_ROOT'] . "/inc/thumb_initialization.php"; 
													?>
										

													<li>
														<a href="../community/board_view.php?board_code=<?= $data["board_code"] ?? '' ?>&amp;idx=<?= $data["idx"] ?? '' ?>">
															<div class="item-container">
																<div class="media-container" style="margin:0 10px 0 5px;">
																	<?php if ($title_img != '' && $data["board_siren"] < 1000) { ?>
																		<?php if (!empty($video_src) && $mp4_thumb_src) { ?>
																			<div class="gallery_img_icon">GIF</div>
																		<?php } ?>
																		
																		<!--data-title-img는 hover시 thumb없이 첫 번째 이미지 볼 수 있게-->
																		<?php if ( !empty($rotate_style) ) { ?>
																			<!--회전(deg)각도가 있는 경우-->
																			<img class="image_hover_preview" src="/thumb.php?src=.<?= $title_img ?? '' ?>" alt="이미지"  style="width:135px; height:95px; <?= $rotate_style ?? '' ?> object-fit: contain;" data-title-img="<?= $title_img ?? '' ?>" >
																		<?php } else { ?>
																			<img class="image_hover_preview" src="/thumb.php?src=.<?= $title_img ?? '' ?>" alt="이미지"  style="width:135px; height:95px;" data-title-img="<?= $title_img ?? '' ?>" >
																		<?php } ?>
																	<?php } else if (isset($str_out_youtube) && $str_out_youtube !== '') { ?>
																		<div class="gallery_img_icon"><i class="fab fa-youtube"></i></div>
																		<img src="<?= $str_out_youtube ?? '' ?>" alt="이미지">
																	<?php } else if (!empty($video_src) && $mp4_thumb_src) { ?>
																		<div class="gallery_img_icon">GIF</div>
																		<img src="<?= $mp4_thumb_src ?? '' ?>" alt="비디오 썸네일">
																	<?php } else { ?>
																		<div class="empty_image view_img2">
																			<img src="../img/loading_empty.png" style="max-width:68px !important; max-height:51px !important;" alt="이미지">
																		</div>
																	<?php } ?>
																</div>

																<!-- 오른쪽 텍스트 -->
																<div class="text-container">
																	<div class="main_right_best_title" style="white-space: nowrap;">
																		<span><?= cut_utf8($data["title"], 20) ?></span>
																	</div>
																	<div class="board-name">
																		<?= isset( $CONFIG["board_name"][$board_code]) ? $CONFIG["board_name"][$board_code] : ''; ?> | <?= date_format2(date_create($data["insert_date"]), "m/d") ?>
																	</div>
																</div>
															</div>
															
															<div class="main_right_border"></div>

															<style>
																/* 전체 컨테이너: 이미지와 텍스트를 수평 정렬 */
																.item-container {
																	display: flex;
																	align-items: center;
																}

																/* 이미지 컨테이너 */
																.media-container {
																	overflow:hidden;
																}
																
																
																.media-container img {
																	width: 68px !important;
																	height: 51px !important;
																	border: none !important;
																	border-radius: 1%;
																}

																/* 텍스트 컨테이너 */
																.text-container {
																	display: flex;
																	flex-direction: column;
																	justify-content: space-between;
																	height: 45px;
																}

																/* 제목 스타일 (오른쪽 상단) */
																.text-container .main_right_best_title {
																	font-weight: 700;
																	letter-spacing: -0.25px;
																	font-size: 14px;
																	
																	word-break: break-all; /* 단어가 길어질 때 자동 줄바꿈 */
																	overflow-wrap: break-word; /* 단어를 잘라서 줄바꿈 */
																}

																/* 게시판 제목 스타일 (오른쪽 하단) */
																.text-container .board-name {
																	color: #909090;
																	font-size: 12px;
																	margin-top: auto; /* 아래쪽으로 배치 */
																}

																/* 경계선 스타일 */
																.main_right_border {
																	border-bottom: 1.1px dotted #CCCCCC;
																	padding-top: 4px;
																	clear: both;
																}
																body.dark .main_right_border {
																	border-bottom: 1.1px dotted #515151;
																}
															</style>
														</a>
													</li>
													
													
												<?php $i++; ?>
											<?php } ?>
										</ul>
									<?php } ?>
								</div>
								<!--// 왼쪽리스트 -->
							</div>
						</td>
					</table>
					
					
<style>		
/* 스타일시트에 다음 CSS를 추가하여 모바일 최적화 및 디자인을 적용합니다. */

.menu-title {
    width: 100%; /* 제목이 전체 너비를 차지하도록 설정 */
    background-color: #626262; /* 제목 배경색 */
	color: #dfdfdf; /* 제목 텍스트 색상 */
    font-weight: bold; /* 제목 텍스트 굵게 표시 */
    padding: 8px 10px; /* 내부 여백 설정 */
	text-shadow:1px 1px #000;
	margin-bottom:5px;
}


.menu-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    list-style: none;
    padding: 0;
}

.menu-container li {
    width: 49%; /* 한 줄에 두 개의 항목 */
    box-sizing: border-box;
    margin: 0;
    padding: 5px;
    background-color: #f0f0f0; /* 배경색 */
    border-radius: 1px; /* 라운드된 모서리 */
    text-align: center; /* 가운데 정렬 */
    margin-bottom: 10px; /* 항목 간격 조절 */
    transition: background-color 0.3s ease; /* 호버 효과를 위한 전환 */
}

.menu-container li:hover {
    background-color: #4286f4; /* 호버 효과 배경색 */
    color: #000; /* 호버 효과 텍스트 색상 */
}

.menu-container a {
    text-decoration: none;
    color: #333;
    font-weight: bold;
    font-size: 14px;
}
</style>

<?php 
	// board_code 값이 설정되지 않았을 경우 기본값을 빈 문자열로 설정합니다.
	$board_code = isset($_GET['board_code']) ? $_GET['board_code'] : '';
?>
	
					
<div class="mLnb">
    <ul class="menu-container">
		<div class="menu-title">베스트/핫딜/행사</div>
		<li><a class="<?= ($board_code == "hot") ? "selected" : "" ?> <?=$_SERVER['PHP_SELF']=='/community/best.php'?'selected':''; ?> <?=(strpos($_SERVER['REQUEST_URI'],"board_code=best") !== false)?"selected":""?>" href="/mobile/community/best.php?&view_mode=thumbnail">실시간 베스트</a></li>
		<li><a class="<?= ($board_code == "hotdeal"   ) ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?board_code=hotdeal"><span style="margin-left:5px;">핫딜게시판</span></a></li>
		<li><a class="<?= ($board_code == "event_board"       ) ? "selected" : "" ?>" href="/mobile/community/board_list.php?board_code=event_board"><span style="margin-left:5px;">행사/이벤트</span></a></li>
		<li><a class="<?= ($board_code == "market"       ) ? "selected" : "" ?>" href="/mobile/community/preview_list.php?view_mode=preview&board_code=market"><span style="margin-left:5px;">판매장터</span></a></li>
	</ul>	
		
	<ul class="menu-container" style="margin-top:10px;">
		<div class="menu-title">커뮤니티</div>
		<li><a class="<?= ($board_code == "issue"   ) ? "selected" : "" ?>" href="/mobile/community/board_list.php?board_code=issue"><span style="margin-left:5px;">이슈광장</span></a></li>
		<li><a class="<?= ($board_code == "free"   ) ? "selected" : "" ?>" href="/mobile/community/board_list.php?board_code=free"><span style="margin-left:5px;">잡담게시판</span></a></li>
		<li><a class="<?= ($board_code == "comic"       ) ? "selected" : "" ?>" href="/mobile/community/board_list.php?board_code=comic"><span style="margin-left:5px;">유머게시판</span></a></li>
		<li><a class="<?= ($board_code == "hobby"       ) ? "selected" : "" ?>" href="/mobile/community/preview_list.php?view_mode=preview&board_code=hobby"><span style="margin-left:5px;">취미게시판</span></a></li>
		<li><a class="<?= ($board_code == "food"  ) ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=food"><span style="margin-left:5px;">음식갤러리</span></a></li>
		<li><a class="<?= ($board_code == "camping"   ) ? "selected" : "" ?>" href="/mobile/community/board_list.php?board_code=camping"><span style="margin-left:5px;">캠핑이야기</span></a></li>
		<li><a class="<?= ($board_code == "traveling"   ) ? "selected" : "" ?>" href="/mobile/community/board_list.php?board_code=traveling"><span style="margin-left:5px;">국내여행 이야기</span></a></li>
		<li><a class="<?= ($board_code == "overseas"    ) ? "selected" : "" ?>" href="/mobile/community/board_list.php?board_code=overseas"><span style="margin-left:5px;">해외여행 이야기</span></a></li>
    </ul>
		
		
		
	<ul class="menu-container" style="margin-top:10px;">
		<div class="menu-title">애니멀 커뮤니티</div>
       
		<li><a class="<?= ($board_code == "home") ? "selected" : "" ?>" 
		href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=home">애니멀 집소개</a></li>
		<li><a class="<?= ($board_code == "animal_food") ? "selected" : "" ?>" 
		href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=animal_food">애니멀 푸드</a></li>
        <li><a class="<?= ($board_code == "fashion") ? "selected" : "" ?>" 
		href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=fashion">애니멀 패션</a></li>
        <li><a class="<?= ($board_code == "myanimal") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=myanimal">내 애니멀소개</a></li>
	   
        <li><a class="<?= ($board_code == "dog") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=dog">강아지</a></li>
        <li><a class="<?= ($board_code == "cat") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=cat">고양이</a></li>
        <li><a class="<?= ($board_code == "parrot") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=parrot">앵무새</a></li>
        <li><a class="<?= ($board_code == "fish") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=fish">물고기</a></li>
		<li><a class="<?= ($board_code == "insect") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=insect">곤충</a></li>
        <li><a class="<?= ($board_code == "reptile") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=reptile">파충류</a></li>
		<li><a class="<?= ($board_code == "bird") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=bird">새(조류)</a></li>
        <li><a class="<?= ($board_code == "animal") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=animal">기타/애니멀</a></li>
        <li><a class="<?= ($board_code == "plant") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=plant">식물게시판</a></li>
		<li><a class="<?= ($board_code == "nature") ? "selected" : "" ?>" href="/mobile/community/gallery_list.php?view_mode=gallery&board_code=nature">풍경/생태/자연</a></li>
    </ul>
</div>

					<!--
					<table>		
						<//--s:커뮤니티 최신글 리스트--
						<td valign="top">
							<div style="border-top:1px solid #dfe1ee;">
								<//--<h3 style="padding:6px 12px; font-size:16px; font-weight:700; line-height:1.5; color:#000;">커뮤니티 최신글</h3>--
							</div>
							
							
							<//------------s:실시간 베스트------------
							<div class="mTab5_1">
								<ul>
									<li class="selected"><a href="/community/best.php?&view_mode=thumbnail">실시간 베스트</a></li>
								</ul>
								<//--라인--
								<div style="width:100%;border-top:2px solid #BDBDBD;"></div>
							</div>
							
							<table>
								<tbody>
									<?php if ($rs->EOF) { ?>
									<?php }else{ ?>								
										<?php foreach( array("rs") as $rs_var ){ ?>
											<?php while( $data = ${$rs_var}->FetchRow() ){ ?>
										
											
												
											<?php
												$sql = "SELECT count(*) FROM tb_comment WHERE c_board_idx = ? AND del_yn = 'N' ";
												$stmt = $db->Prepare($sql);
												$comment_count = $db->GetOne($stmt, array($data["idx"]));
											?>

								
											<tr>
												<td style="padding:9px 0; height:22px; border-top:1px solid #eee;">
													<?php if( $data["board_siren"] <= 10 ){ ?>
														
														<div style="text-align:left;">
															<?php if($search_date == ''){ ?>
																<a href="board_view.php?<?= $total_param ?? '' ?>&board_code=best&idx=<?= $data["idx"] ?? '' ?>">
															<?php } else { ?>
																<a href="board_view.php?<?= $total_param ?? '' ?>&board_code=best&idx=<?= $data["idx"] ?? '' ?>&amp;search_date=<?= $search_date ?? '' ?>">
															<?php } ?>
																<?php if( $data["board_siren"] < 1000 ){?>
																	<span style="display:inline-block; margin-left:2px; white-space:nowrap; font-size:1.1em; font-weight:400;">
																		<?= cut_utf8($data["title"], 70) ?>
																		<span style="color:#cc3b3f; font-weight:900;">[<?= $comment_count ?? '' ?>]</span>
																	</span>
																<?php } ?>
															</a>
														</div>
													<?php } ?>
														

												</td>
											</tr>
												
											<?php } ?>
										<?php } ?>
									<?php } ?>
								</tbody>
							</table>
							<//------------e:실시간 베스트------------
							
							
							


							<//------------s:이슈광장------------				
							<div class="mTab5_1" style="margin-top:30px;">
								<ul>
									<li class="selected"><a href="/community/board_list.php?board_code=issue">이슈광장</a></li>
								</ul>
								<//--라인--
								<div style="width:100%;border-top:2px solid #BDBDBD;"></div>
							</div>
							
							<table>
								<tbody>
									<?php if ($issue_rs->EOF) { ?>
									<?php }else{ ?>								
										<?php $i = 0; ?>
										<?php while ($data = $issue_rs->FetchRow()) { ?>
									
										<?php
											$sql = "SELECT count(*) FROM tb_comment WHERE c_board_idx = ? AND del_yn = 'N' ";
											$stmt = $db->Prepare($sql);
											$comment_count = $db->GetOne($stmt, array($data["idx"]));
										?>

							
										<tr>
											<td style="padding:9px 0; height:22px; border-top:1px solid #eee;">
												<?php if( $data["board_siren"] <= 10 ){ ?>
													<div style="text-align:left;">
														<a href="../community/board_view.php?board_code=issue&amp;idx=<?= $data["idx"] ?? '' ?>">
															<?php if( $data["board_siren"] < 1000 ){?>
																<span style="display:inline-block; margin-left:2px; white-space:nowrap; font-size:1.1em; font-weight:400;">
																	<?= cut_utf8($data["title"], 70) ?>
																	<span style="color:#cc3b3f; font-weight:900;">[<?= $comment_count ?? '' ?>]</span>
																</span>
															<?php } ?>
														</a>
													</div>
												<?php } ?>
											</td>
										</tr>
											
										<?php } ?>
									<?php } ?>
								</tbody>
							</table>
							<//------------e:이슈광장------------
							
							
							
							
							
							
							<//------------s:내 애니멀소개------------			
							<div class="mTab5_1" style="margin-top:30px;">
								<ul>
									<li class="selected"><a href="/community/board_list.php?board_code=myanimal">내 애니멀소개</a></li>
								</ul>
								<//--라인--
								<div style="width:100%;border-top:2px solid #BDBDBD;"></div>
							</div>
							
							<table>
								<tbody>
									<?php if ($myanimal_rs->EOF) { ?>
									<?php }else{ ?>								
										<?php $i = 0; ?>
										<?php while ($data = $myanimal_rs->FetchRow()) { ?>
									
										<?php
											$sql = "SELECT count(*) FROM tb_comment WHERE c_board_idx = ? AND del_yn = 'N' ";
											$stmt = $db->Prepare($sql);
											$comment_count = $db->GetOne($stmt, array($data["idx"]));
										?>

							
										<tr>
											<td style="padding:9px 0; height:22px; border-top:1px solid #eee; border-top:1px solid #eee;">
												<?php if( $data["board_siren"] <= 10 ){ ?>
													<div style="text-align:left;">
														<a href="../community/board_view.php?board_code=myanimal&amp;idx=<?= $data["idx"] ?? '' ?>">
															<?php if( $data["board_siren"] < 1000 ){?>
																<span style="display:inline-block; margin-left:2px; white-space:nowrap; font-size:1.1em; font-weight:400;">
																	<?= cut_utf8($data["title"], 70) ?>
																	<span style="color:#cc3b3f; font-weight:900;">[<?= $comment_count ?? '' ?>]</span>
																</span>
															<?php } ?>
														</a>
													</div>
												<?php } ?>
											</td>
										</tr>
											
										<?php } ?>
									<?php } ?>
								</tbody>
							</table>
							<//------------e:내 애니멀소개------------




							<//------------s:핫딜게시판------------				
							<div class="mTab5_1" style="margin-top:30px;">
								<ul>
									<li class="selected"><a href="/community/board_list.php?board_code=hotdeal">핫딜게시판</a></li>
								</ul>
								<//--라인--
								<div style="width:100%;border-top:2px solid #BDBDBD;"></div>
							</div>
							
							<table>
								<tbody>
									<?php if ($hotdeal_rs->EOF) { ?>
									<?php }else{ ?>								
										<?php $i = 0; ?>
										<?php while ($data = $hotdeal_rs->FetchRow()) { ?>
									
										<?php
											$sql = "SELECT count(*) FROM tb_comment WHERE c_board_idx = ? AND del_yn = 'N' ";
											$stmt = $db->Prepare($sql);
											$comment_count = $db->GetOne($stmt, array($data["idx"]));
										?>

							
										<tr>
											<td style="padding:9px 0; height:22px; border-top:1px solid #eee;">
												<?php if( $data["board_siren"] <= 10 ){ ?>
													<div style="text-align:left;">
														<a href="../community/board_view.php?board_code=myanimal&amp;idx=<?= $data["idx"] ?? '' ?>">
															<?php if( $data["board_siren"] < 1000 ){?>
																<span style="display:inline-block; margin-left:2px; white-space:nowrap; font-size:1.1em; font-weight:400;">
																	<?= cut_utf8($data["title"], 70) ?>
																	<span style="color:#cc3b3f; font-weight:900;">[<?= $comment_count ?? '' ?>]</span>
																</span>
															<?php } ?>
														</a>
													</div>
												<?php } ?>
											</td>
										</tr>
											
										<?php } ?>
									<?php } ?>
								</tbody>
							</table>
							<//------------e:핫딜게시판------------
						</td>
						<//--e:커뮤니티 최신글 리스트--
					</tr>
				</table>
				-->
				
				
			</div>
			<!-- //본문 -->
		</div>
	
	
	<!--// container -->
	<!-- 푸터 -->
	<?php include "../inc/footer.php"; ?>
	<!-- //푸터 -->
</div>
<!-- 닉네임 팝업 -->
<?php // include "../include/profile_menu.php"; ?>
</body>
</html>

<script>
document.getElementById("community_main_ul_list").style.display="block";
//today_list 불러온 후 display block, 아니면 깜빡이는 FOUC현상 있음, <html>부분과 script 연계
</script>