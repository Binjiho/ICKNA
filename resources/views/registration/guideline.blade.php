@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
		<div class="page-tit-wrap inner-layer">
			<h3 class="page-tit">Registration Guidelines</h3>
		</div>
		<div class="sub-conbox inner-layer">
			<div class="sub-tit-wrap">
				<h3 class="sub-tit">Important Date</h3>
			</div>
			<div class="guideline-top-wrap">
				<!-- <div class="bg-box text-center">
					Pre-Registration: <span class="text-blue">October 18 (Sun), 2026</span>
				</div> -->
				<ul class="abs-dates">
                    <li>
                        <p>
														Pre-registration Deadline
														<strong class="date">October 18 (Sun), 2026</strong>
                        </p>
                        <span class="icon"><img src="/assets/image/sub/ic_regist_dates01.png" alt=""></span>
                    </li>
                    <li>
                        <p>
														On-site Registration
														<strong class="date">November 26 (Thu) – 27 (Fri), 2026</strong>
                        </p>
                        <span class="icon"><img src="/assets/image/sub/ic_regist_dates02.png" alt=""></span>
                    </li>
                </ul>
				<div class="btn-wrap text-center">
					<a onclick="alert('Will be updated.');" -href="#" class="btn btn-type1 color-type4">Go to Online Registration <span class="arrow"><img src="/assets/image/sub/ic_btn_arr.png" alt=""></span></a>
				</div>
			</div>
			<div class="sub-tit-wrap">
				<h3 class="sub-tit">Registration Process</h3>
			</div>
			<div class="regist-progress-wrap">
				<ul class="regist-progress js-scroll-event">
					<li class="ani3-01">
						<div class="img-wrap">
							<img src="/assets/image/sub/ic_regist_step01.svg" alt="">
						</div>
						<span class="dot"></span>
						<div class="text-wrap">
							<span>Step 1</span>
							<strong>Sign-up</strong>
						</div>
					</li>
					<li class="ani3-02">
						<div class="img-wrap">
							<img src="/assets/image/sub/ic_regist_step02.svg" alt="">
						</div>
						<span class="dot"></span>
						<div class="text-wrap">
							<span>Step 2</span>
							<strong>Online Registration</strong>
						</div>
					</li>
					<li class="ani3-03">
						<div class="img-wrap">
							<img src="/assets/image/sub/ic_regist_step03.svg" alt="">
						</div>
						<span class="dot"></span>
						<div class="text-wrap">
							<span>Step 3</span>
							<strong>Acknowledgement of Registration</strong>
						</div>
					</li>
					<li class="ani3-04">
						<div class="img-wrap">
							<img src="/assets/image/sub/ic_regist_step04.svg" alt="">
						</div>
						<span class="dot"></span>
						<div class="text-wrap">
							<span>Step 4</span>
							<strong>Payment</strong>
						</div>
					</li>
					<li class="ani3-05">
						<div class="img-wrap">
							<img src="/assets/image/sub/ic_regist_step05.svg" alt="">
						</div>
						<span class="dot"></span>
						<div class="text-wrap">
							<span>Step 5</span>
							<strong>Complete</strong>
						</div>
					</li>
				</ul>
			</div>
			<ul class="list-type list-type-chk type2">
				<li>
					Acknowledgement of Registration
					<ul class="list-type list-type-dot">
						<li>Acknowledgement of Registration will be sent to you via e-mail after your online registration.</li>
					</ul>
				</li>
				<li>
					Payment Status (Check on ‘My Page’)
					<ul class="list-type list-type-dot">
						<li>
							You can check your payment status on your ‘My Page’
							<div class="payment-status">
								<p><span class="bg-gradient">Payment needed</span> Payment has not been made yet. (Your wire transfer payment is being confirmed.)</p>
								<p><span class="bg-gradient">Completed</span>	Online registration and payment have been successfully completed.</p>
							</div>
						</li>
						<li>Payment Status will be changed from ‘Payment needed’ to ‘Completed’ within three weeks of clearance of your payment.</li>
					</ul>
				</li>
				<li>
					Confirmation of Registration
					<ul class="list-type list-type-dot">
						<li>Confirmation of Registration will be sent to you via e-mail within three weeks upon making the appropriate payment.</li>
						<li>After your registration is confirmed, you can download your receipt at ‘My page’</li>
					</ul>
				</li>
			</ul>
			<div class="sub-tit-wrap">
				<h3 class="sub-tit">Registration Fee</h3>
			</div>
			<div class="table-wrap scroll-x touch-help">
				<table class="cst-table">
					<colgroup>
						<col style="width: 10%;">
						<col style="width: 30%;">
						<col style="width: 30%;">
						<col style="width: 30%;">
					</colgroup>
					<thead>
						<tr>
							<th colspan="2">Category </th>
							<th>Pre-registration </th>
							<th>On-site </th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th rowspan="7">Domestic</th>
							<th>만    65세 이상 회원</th>
							<td colspan="2" >Waived</td>
						  </tr>
						  <tr>
							<th>전문의</th>
							<td>KRW    200,000</td>
							<td>KRW    250,000</td>
						  </tr>
						  <tr>
							<th>전임의, 군복무</th>
							<td>KRW    120,000</td>
							<td>KRW    150,000</td>
						  </tr>
						  <tr>
							<th>전공의</th>
							<td>KRW    100,000</td>
							<td>KRW    130,000</td>
						  </tr>
						  <tr>
							<th>타과/비회원</th>
							<td>KRW    300,000</td>
							<td>KRW    300,000</td>
						  </tr>
						  <tr>
							<th>피교육자(연구원 등)</th>
							<td>KRW    150,000</td>
							<td>KRW    150,000</td>
						  </tr>
						  <tr>
							<th>의과대학/의전원생</th>
							<td>KRW    50,000</td>
							<td>KRW    70,000</td>
						  </tr>
						  <tr>
							<th rowspan="3">Overseas</th>
							<th>Specialist</th>
							<td>USD    250</td>
							<td>USD    300</td>
						  </tr>
						  <tr>
							<th>Resident/ Trainee</th>
							<td>USD    200</td>
							<td>USD    250</td>
						  </tr>
						  <tr>
							<th>Non-Physician<br />
							  (including nurses, technicians, and allied health professionals)</th>
							<td>USD    150</td>
							<td>USD    200</td>
						  </tr>
					</tbody>
				</table>
			</div>
			<p class="mt-10">※ Trainee Verification Documents</p>
			<ul class="list-type list-type-dot mt-10">
				<li>There is no designated form. Please submit a letter of recommendation for registration signed by the Head of the Neurology Department or the head of your institution to <a href="mailto:kna1982@neuro.or.kr">kna1982@neuro.or.kr</a></li>
				<li>Please note that CME credits will not be awarded for trainee registration.</li>
			</ul>
			<div class="sub-tit-wrap">
				<h3 class="sub-tit">Payment method</h3>
			</div>
			<p>Credit Card</p>
			<ul class="list-type list-type-dot mt-10">
				<li>Payment by credit card is available only through the on-line registration system.</li>
				<li>All service charges of credit cards are to be paid by the registrants.</li>
				<li>The actual debit amount is subject to change according to the exchange rate.</li>
			</ul>

			<div class="sub-tit-wrap">
				<h3 class="sub-tit">ICKNA 2026 Travel Grant</h3>
			</div>
			<ul class="list-type list-type-dot mt-10">
				<li>Applicants must be under the age of 45 and must have completed registration and abstract submission.</li>
				<li>A travel grant of USD 500 will be awarded to selected participants through the congress review process.</li>
				<li>Supporting documents may be requested for verification.</li>
			</ul>
		</div>
    </article>
@endsection

@section('addScript')

@endsection
