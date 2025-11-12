<style>
	.homeTabbar{
		position:fixed; bottom:0; left:0; right:0; z-index:9999;
		display:grid; grid-template-columns:repeat(4,1fr);
		border-top:1px solid rgba(0,0,0,.06);
		background:rgba(255,255,255,.9);
		backdrop-filter:saturate(160%) blur(10px);
		-webkit-backdrop-filter:saturate(160%) blur(10px);
	}
	.homeTabbar a{
		display:flex; flex-direction:column; align-items:center; justify-content:center;
		padding:10px 6px;
		color:#8b6666; font-size:12.5px; text-decoration:none;
		transition:color .2s,transform .15s;
	}
	.homeTabbar a .ico{ font-size:20px; line-height:1; }
	.homeTabbar .lbl{ margin-top:2px; font-weight:600; }
	.homeTabbar a.on{ color:var(--accent); font-weight:700; position:relative; }
	.homeTabbar a.on::after{
		content:"";
		position:absolute; bottom:4px; left:50%; transform:translateX(-50%);
		width:24px; height:2px; border-radius:2px;
		background:linear-gradient(90deg,var(--accent),var(--accent-sub));
	}
	@supports(padding:max(0px)){
		.homeTabbar{ padding-bottom:max(env(safe-area-inset-bottom),0px); }
	}
	footer, .footer{ position:static !important; }
</style>


<!-- 하단 탭 -->
<nav class="homeTabbar" role="navigation" aria-label="하단 탭">
	<a class="<?=(strpos($__uri,'/mobile/ai/index.php')!==false?'on':'')?>" href="/mobile/ai/index.php" aria-label="AI">
		<i class="ico fa-solid fa-robot"></i><div class="lbl">AI</div>
	</a>
	<a class="<?=(strpos($__uri,'/mobile/search/individual_area.php')!==false?'on':'')?>" href="/mobile/search/individual_area.php" aria-label="검색">
		<i class="ico fa-solid fa-magnifying-glass"></i><div class="lbl">검색</div>
	</a>
	<a class="<?=(strpos($__uri,'/mobile/mobile_register/m_registration_individual.php')!==false?'on':'')?>" href="/mobile/mobile_register/m_registration_individual.php" aria-label="등록">
		<i class="ico fa-solid fa-plus"></i><div class="lbl">등록</div>
	</a>
	<a class="<?=(strpos($__uri,'/mobile/community/')!==false?'on':'')?>" href="../community/community_main.php" aria-label="커뮤니티">
		<i class="ico fa-solid fa-comments"></i><div class="lbl">커뮤니티</div>
	</a>
</nav>