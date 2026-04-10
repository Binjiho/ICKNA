@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
			<div class="page-tit-wrap inner-layer">
				<h3 class="page-tit">Venue &amp; Transportation</h3>
			</div>
			<div class="sub-conbox venue-conbox inner-layer">
				<div class="venue-top-wrap">
					<div class="map-info">
						<img src="/assets/image/sub/img_lotte_logo.png" alt="">
						<p>30 Eulji-ro, Jung-gu, Seoul, Republic of Korea</p>
					</div>
					<div class="map-wrap">
						<div class="img-wrap">
							<img src="/assets/image/sub/img_venue.png" alt="">
						</div>
						<div class="map-area">
							<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3162.5653006359953!2d126.9784041!3d37.5653042!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x357ca2edff4360f7%3A0x3b5a131fe5e3d759!2z66Gv642w7Zi47YWUIOyEnOyauA!5e0!3m2!1sko!2skr!4v1773907412025!5m2!1sko!2skr" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
						</div>
					</div>
				</div>
				<div class="sub-tab-wrap">
					<ul class="sub-tab-menu js-tab-menu n3">
						<li class="on"><a href="#n">BUS</a></li>
						<li><a href="#n">Subway</a></li>
						<li><a href="#n">K Limousine Bus</a></li>
					</ul>
				</div>
				<div class="sub-tab-con js-tab-con" style="display: block;">
					<div class="venue-tit-wrap">
						<h4 class="venue-tit ic-bus">By BUS</h4>
					</div>
					<ul class="transportation-info">
						<li>
							<p class="tit">In front of LOTTE Department</p>
							<div class="info">
								<ul>
									<li class="has-line"><span class="line-green">Local Line(Green)</span> 7017, 7021</li>
									<li class="has-line"><span class="line-blue">Main Line(Blue)</span> 100, 143, 151, 152, 202, 261, 262, 405, 501, 701, 702A, 702B, 705</li>
									<li class="has-line"><span class="line-gray">Main Line(Blue/Night)</span> N10, N30, N40</li>
								</ul>
							</div> 
						</li>
						<li>
							<p class="tit">In front of LOTTE Young Plaza</p>
							<div class="info">
								<ul>
									<li class="has-line"><span class="line-blue">Main Line(Blue)</span> 100, 143, 151, 152, 202, 261, 262, 405, 501, 701, 702A, 702B, 705</li>
									<li class="has-line"><span class="line-gray">Main Line(Blue/Night)</span> N10, N30, N40</li>
									<li class="has-line"><span class="line-red">Broad Line(Red)</span>  2500, 9701</li>
									<li class="has-line"><span class="line-red">Express Line</span>  9301</li>
								</ul>
							</div>
						</li>
						<li>
							<p class="tit">Opposite to LOTTE Young Plaza<br><span class="help-text text-gray">(Entrance of Myeong-Dong)</span></p>
							<div class="info">
								<ul>
									<li class="has-line"><span class="line-green">Local Line(Green)</span>  7017, 7021, 7022</li>
									<li class="has-line"><span class="line-blue">Main Line(Blue)</span>  100, 103, 105, 143, 151, 152, 162, 163, 201, 202, 261, 262, 401, 406, 408, 500, 504, 701, 704</li>
									<li class="has-line"><span class="line-gray">Main Line(Blue/Night)</span>  N10, N30</li>
								</ul>
							</div>
						</li>
						<li>
							<p class="tit">In front of Kook-min bank</p>
							<div class="info">
								<ul>
									<li class="has-line"><span class="line-red">Broad Line(Red)</span>  7900, 8800, 9401, 9401B, M4101, M4102, M4108, M5107, M5115, M5121</li>
									<li class="has-line"><span class="line-red">Express Line</span> 1005-1, 1150, 5000, 5005, 5007, 5500, 5500-1, 5500-2, 8100, 9000, 9001, 9003, 9007, 9300, 9301</li>
									<li class="has-line"><span class="line-gray">Airport Line</span> 6001, 6015</li>
								</ul>
							</div>
						</li>
					</ul>
				</div>
				<div class="sub-tab-con js-tab-con">
					<div class="venue-tit-wrap">
						<h4 class="venue-tit ic-sub">By Subway</h4>
					</div>
					<ul class="transportation-info">
						<li>
							<p class="tit"><span class="has-line"><span class="line-num line-1">1</span> Line 1 City Hall Station</span></p>
							<div class="info">
								Exit 5
								<p class="help-text text-gray mt-10">10-minute walk</p>
							</div>
						</li>
						<li>
							<p class="tit"><span class="has-line"><span class="line-num line-2">2</span> Line 2 Euljiro 1-ga Station</span></p>
							<div class="info">
									Exit 8
									<p class="help-text text-gray mt-10">1-minute walk</p>
							</div>
						</li></ul>
				</div>
				<div class="sub-tab-con js-tab-con">
					<div class="venue-tit-wrap">
						<h4 class="venue-tit ic-bus">By K Limousine Bus</h4>
					</div>
					<ul class="transportation-info">
						<li>
							<p class="tit">K LIMOUSINE INFORMATION</p>
							<div class="info">
								<ul class="list-type list-type-dot">
									<li><strong>Course Time :</strong> About 1 hour 20 min</li>
									<li><strong>Fare :</strong> Adult (18,000won), Child (Age 6~12, 12,000won)</li>
									<li><strong>Limousine bus Number :</strong> 6701</li>
								</ul>
							</div>
						</li>
						<li>
							<p class="tit">Boarding</p>
							<div class="info">
								<ul class="list-type list-type-dot">
									<li>Terminal 1 - 3B / 4A</li>
									<li>Terminal 2 - 18</li>
								</ul>
								<p class="help-text text-gray mt-10">
									* Ticket Purchase: Bus Ticket Office at Transportation Center <br>
									(Tickets for buses departing from the hotel entrance are available at the front desk.)
								</p>
							</div>
						</li>
						<li>
							<p class="tit">Route</p>
							<div class="info">
								<ul class="list-type list-type-num">
									<li><strong>From LOTTE HOTEL SEOUL :</strong> Hotel → ICN Terminal 1 → ICN Terminal 2</li>
									<li><strong>From Incheon International Airport :</strong> ICN Terminal 2 → ICN Terminal 1 → Hotel</li>
								</ul>
							</div>
						</li>
					</ul>
				</div>
			</div>
    </article>
@endsection

@section('addScript')

@endsection
