@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
			<div class="page-tit-wrap inner-layer">
				<h3 class="page-tit">Visa &amp; K-ETA</h3>
			</div>
			<div class="sub-conbox inner-layer">
				<div class="sub-tit-wrap">
					<h3 class="sub-tit">Visa</h3>
				</div>
				<ul class="list-type list-type-bar">
					<li>All foreign visitors entering the Republic of Korea must possess a valid passport.</li>
					<li>Participants should apply for a Korean visa and receive it in their country before departure. (Except those from countries who have visa exemption agreements with Korea.)</li>
					<li>Please visit the “Visa Navigator” below to check whether a visa is required.</li>
					<li>Participants who require an invitation letter to receive their visa should contact the secretariat after payment of the registration fee.</li>
					<li>If you need any other documents, please contact the ICKNA 2026 Secretariat. (Email: <a href="mailto:info@ickna.or.kr">info@ickna.or.kr</a>)</li>
				</ul>
				<div class="btn-wrap text-center">
					<a href="https://www.visa.go.kr/openPage.do?MENU_ID=10101" target="_blank" class="btn btn-type1 color-type4">Visa Navigator</a>
				</div>
				<div class="sub-tit-wrap">
					<h3 class="sub-tit">K-ETA Application Guide</h3>
				</div>
				<ul class="list-type list-type-decimal mt-20">
					<li>K-ETA eligible nationals, who wish to enter visa-free the Republic of Korea, must obtain K-ETA approval before boarding the flight or ship. Please keep in mind that the assessment can take more than 72 hours depending of the situation (ex, an increased number of K-ETA applications, applicants’ circumstances, etc.). Therefore, please apply for K-ETA with sufficient time.</li><br>
					<li>Each approved K-ETA allows multiple visits to the Republic of Korea within the validity period of K-ETA (3 years in general). However, K-ETA approval is not a guarantee of entry into the Republic of Korea. The final decision of a traveler’s entry will be made by the immigration official of the Republic of Korea at the port of entry.</li><br>
					<li>The validity period of K-ETA(3 years in general) is irrelevant with the allowed period of visa-free stay. Those who enter the country via K-ETA cannot stay beyond the allowed period of visa-free stay permitted by nationality. The allowed period of visa-free stay per entry differs by nationality. Therefore, please refer to Allowed period of stay at [K-ETA Application Eligibility Guide].</li><br>
					<li>K-ETA approval may be denied or cancelled in any case of submitting false or inaccurate information on the K-ETA application, and that person may be subject to penalties or entry restriction according to relevant Korean laws. The same will be applicable to those who are applying on behalf of the applicant.</li><br>
					<li>The K-ETA fee is KRW 10,000 (additional fee excluded) and is non-refundable even if the application is denied.<br>※ K-ETA Center is not responsible for any third party(agency, etc.) fees for the transaction.</li><br>
					<li>Even if your K-ETA has not expired, you are required to apply for a new K-ETA if there are any changes to your information, such as name, sex, date of birth, nationality, passport information (passport number, passport expiration date), infectious disease or criminal record.</li><br>
					<li>If there are any changes to your purpose of entry, address in Korea or contact information after your K-ETA approval, you are required to update such information through the K-ETA website (K-ETA application results – Edit Information) before entering Korea. Failure to do so may result in unfavorable measures such as entry denial.</li><br>
					<li>Those with K-ETA approval can go through entry immigration more conveniently, as they will be exempted from submitting the arrival card upon entry. K-ETA application by proxy is available, and one person can apply for up to a total of 50 people and make the payment at once.</li><br>
					<li>If you hold both K-ETA and a valid Residence Card (or Overseas Korean Resident Card) when you enter South Korea, you are firstly granted the status of stay and according to your Residence Card (or Oversea Korean Resident Card). Based on the Article 37-1 of the Immigration Control Act, you can enter the country via K-ETA only if you exited South Korea in the past or if you return your card at the moment of entry. Please note that if you hold a valid visa, you are firstly granted the status of stay and period of stay according to your visa (regardless of your possessing K-ETA).</li>
				</ul>
				<div class="sub-tit-wrap">
					<h3 class="sub-tit">Notice on Temporary Exemption of K-ETA for 22 countries/regions(as of April 1, 2023)</h3>
				</div>
				<p>
					<strong><u>K-ETA will be temporarily exempted to the 22 countries/regions listed below until December 31, 2026.</u></strong><br>
					Kindly note, if a traveler who is eligible for K-ETA temporary exemption wants to apply for K-ETA to receive benefits such as not having to submit an arrival card upon entry, he/she may apply for K-ETA and pay the fee. ※ Previously approved K-ETA will remain valid until its expiry date.
				</p>
				<div class="sub-tit-wrap">
					<h3 class="sub-tit">Countries/regions eligible for K-ETA temporary exemption (as of April 1, 2023)</h3>
				</div>
				<div class="table-wrap">
					<table class="cst-table">
						<colgroup>
							<col style="width: 20%;">
							<col style="width: 80%;">
						</colgroup>
						<tbody>
							<tr>
								<th>Asia (5)</th>
								<td class="text-left">Hong Kong, Japan, Macao, Singapore, Taiwan</td>
							</tr>
							<tr>
								<th>Americas (2)</th>
								<td class="text-left">Canada, USA (including Guam)</td>
							</tr>
							<tr>
								<th>Europe (13)</th>
								<td class="text-left">Austria, Belgium, Denmark, Finland, France, Germany, Italy, Netherlands, Norway, Poland, Spain, Sweden, UK</td>
							</tr>
							<tr>
								<th>Oceania (2)</th>
								<td class="text-left">Australia, New Zealand</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="sub-tit-wrap">
					<h3 class="sub-tit">For more detailed information, please refer to the official K-ETA website.</h3>
				</div>
				<ul class="visa-site-list">
					<li>
						<a href="https://www.youtube.com/watch?v=uniP4VL3m6w" class="btn btn-type1 gradient-type1">How to Apply for K-ETA</a>
					</li>
					<li>
						<a href="https://www.k-eta.go.kr/portal/apply/viewstep1.do" class="btn btn-type1 gradient-type1">Apply for K-ETA</a>
					</li>
					<li>
						<a href="https://www.k-eta.go.kr/portal/apply/viewapplysearch.do" class="btn btn-type1 gradient-type1">Check K-ETA Results</a>
					</li>
				</ul>
			</div>
    </article>
@endsection

@section('addScript')

@endsection
