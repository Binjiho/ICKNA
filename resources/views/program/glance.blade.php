@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
			<div class="page-tit-wrap inner-layer">
				<h3 class="page-tit">Program at a Glance</h3>
			</div>
			<div class="sub-conbox inner-layer">
				<div class="sub-tab-wrap">
					<ul class="sub-tab-menu js-tab-menu n2">
						<li class="on"><a href="#n">November 26 (Thursday)</a></li>
						<li><a href="#n">November 27 (Friday)</a></li>
					</ul>
				</div>
				<div class="sub-tab-con js-tab-con" style="display: block;">
					<div class="table-wrap scroll-x touch-help">
						<table class="cst-table pag-table">
							<colgroup>
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
							</colgroup>
							<thead>
								<tr>
									<th>Time Place</th>
									<th>Room A<br><span class="help-text">(Crystal 1+2)</span></th>
									<th>Room B<br><span class="help-text">(Crystal 3)</span></th>
									<th>Room C<br><span class="help-text">(Sapphire 2+3)</span></th>
									<th>Room D<br><span class="help-text">(Sapphire 4)</span></th>
									<th>Room E<br><span class="help-text">(Emerald Room)</span></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>08:00-09:00</td>
									<td colspan="4">Registration</td>
									<td rowspan="9">　</td>
								</tr>
								<tr>
									<td>09:00-09:30</td>
									<td class="bg-green">Opening Ceremony</td>
									<td>　</td>
									<td colspan="2" rowspan="3">　</td>
								</tr>
								<tr>
									<td>09:30-10:20</td>
									<td class="bg-orange">Plenary    Lecture 1 <br>Presidental Lecture</td>
									<td rowspan="3" class="bg-green2">EANF Session</td>
								</tr>
								<tr>
									<td>10:20-10:30</td>
									<td>Break&nbsp;</td>
								</tr>
								<tr>
									<td>10:30~12:00</td>
									<td class="bg-blue">Scientific    Session 1&nbsp;</td>
									<td class="bg-blue">Scientific Session 2</td>
									<td class="bg-purple">Oral Presentation 1</td>
								</tr>
								<tr>
									<td>12:00-13:00</td>
									<td colspan="4">Luncheon symposium</td>
								</tr>
								<tr>
									<td>13:00-14:20</td>
									<td colspan="4" class="bg-pink">Poster Session 1 (3F. Pine Room + Sapphire 1)</td>
								</tr>
								<tr>
									<td>14:20-15:10</td>
									<td class="bg-orange">Plenary    Lecture 2&nbsp;</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
								</tr>
								<tr>
									<td>15:10~16:40</td>
									<td class="bg-blue">Scientific    Session 3</td>
									<td class="bg-blue">Scientific    Session 4</td>
									<td class="bg-blue">Scientific Session 5</td>
									<td class="bg-purple">Oral Presentation 2</td>
								</tr>
								<tr>
									<td>17:00~18:00</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
									<td class="bg-purple">Meeting    of Department <br>Chairs of Teaching Hospitals<br>(수련과장회의)<br>(17:00~18:00)</td>
								</tr>
								<tr>
									<td>&nbsp; 18:00~</td>
									<td colspan="2" class="bg-green">Networking Dinner</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
								</tr>
							</tbody>
							<!-- <tbody>
								<tr>
									<td>08:00-09:00</td>
									<td colspan="4">Registration</td>
									<td rowspan="9">　</td>
								</tr>
								<tr>
									<td>09:00-09:30</td>
									<td class="bg-green">Opening Ceremony</td>
									<td colspan="3" rowspan="2">　</td>
								</tr>
								<tr>
									<td>09:30-10:20</td>
									<td class="bg-orange">Plenary    Lecture 1<br>Myung's Memorial Lecture</td>
								</tr>
								<tr>
									<td>10:20-10:30</td>
									<td colspan="4">Break </td>
								</tr>
								<tr>
									<td>10:30~12:00</td>
									<td class="bg-blue">Scientifc Session 1</td>
									<td class="bg-blue">Scientifc Session 2</td>
									<td class="bg-blue">Scientifc Session 3</td>
									<td class="bg-purple">Oral Presentation 1</td>
								</tr>
								<tr>
									<td>12:00-13:00</td>
									<td colspan="4">Luncheon Symposium</td>
								</tr>
								<tr>
									<td>13:00-14:20</td>
									<td class="bg-pink" colspan="4">Poster Session 1 (Pine Room &amp; Sapphire 1, 3F)</td>
								</tr>
								<tr>
									<td>14:20-15:10</td>
									<td class="bg-orange">Plenary    Lecture 2<br>Dementia</td>
									<td class="bg-green2" rowspan="2">EANF Session</td>
									<td>　</td>
									<td>　</td>
								</tr>
								<tr>
									<td>15:10~16:40</td>
									<td class="bg-blue">Scientifc Session 4</td>
									<td class="bg-blue">Scientifc Session 5</td>
									<td class="bg-purple">Oral Presentation 2</td>
								</tr>
								<tr>
									<td>17:00-18:00</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
									<td class="bg-purple">Meeting of    Department <br>Chairs of Teaching Hospitals<br>(수련과장회의)</td>
								</tr>
								<tr>
									<td>  18:00~</td>
									<td class="bg-green" colspan="2">Networking Dinner</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
								</tr>
							</tbody> -->
						</table>
					</div>
				</div>
				<div class="sub-tab-con js-tab-con">
					<div class="table-wrap scroll-x touch-help">
						<table class="cst-table pag-table">
							<colgroup>
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
							</colgroup>
							<thead>
								<tr>
									<th>Time Place</th>
									<th>Room A<br><span class="help-text">(Crystal 1+2)</span></th>
									<th>Room B<br><span class="help-text">(Crystal 3)</span></th>
									<th>Room C<br><span class="help-text">(Sapphire 2+3)</span></th>
									<th>Room D<br><span class="help-text">(Sapphire 4)</span></th>
									<th>Room E<br><span class="help-text">(Emerald Room)</span></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>09:30-10:20</td>
									<td class="bg-orange">Plenary Lecture    3<br>Myung's Memorial Lecture</td>
									<td></td>
									<td></td>
									<td></td>
									<td rowspan="2"></td>
								</tr>
								<tr>
									<td>10:20-10:30</td>
									<td colspan="3">Break</td>
									<td></td>
								</tr>
								<tr>
									<td>10:30~12:00</td>
									<td class="bg-blue">Scientific Session 6</td>
									<td class="bg-blue">Scientific Session 7</td>
									<td class="bg-blue">Scientific Session 8</td>
									<td class="bg-purple">Oral Presentation 3</td>
									<td class="bg-purple2">Board of Delegates<br>(평의원회)</td>
								</tr>
								<tr>
									<td>12:00-13:00</td>
									<td colspan="5">Luncheon Symposium</td>
								</tr>
								<tr>
									<td>13:00-14:20</td>
									<td colspan="4" class="bg-pink">Poster Session 2 (3F. Pine    Room + Sapphire 1)</td>
									<td rowspan="3" class="bg-yellow2">PSG Workshop</td>
								</tr>
								<tr>
									<td>14:20-15:10</td>
									<td class="bg-orange">Plenary Lecture 4</td>
									<td></td>
									<td></td>
									<td class="bg-yellow">Special lecture</td>
								</tr>
								<tr>
									<td>15:10~16:40</td>
									<td class="bg-blue">Scientific Session 9</td>
									<td class="bg-blue">Scientific Session 10</td>
									<td class="bg-blue">Scientific Session 11</td>
									<td class="bg-blue">Scientific Session 12</td>
								</tr>
								<tr>
									<td>16:40~17:00</td>
									<td class="bg-green">Closing    Ceremony</td>
									<td></td>
									<td></td>
									<td></td>
									<td></td>
								</tr>
							</tbody>
							<!-- <tbody>
								<tr>
									<td>09:30-10:20</td>
									<td class="bg-orange">Presidential    Lecture 3<br>Headaches </td>
									<td>　</td>
									<td>　</td>
									<td rowspan="3">　</td>
									<td rowspan="2">　</td>
								</tr>
								<tr>
									<td>10:20-10:30</td>
									<td colspan="3">Break </td>
								</tr>
								<tr>
									<td>10:30~12:00</td>
									<td class="bg-blue">Scientifc Session 6</td>
									<td class="bg-blue">Scientifc Session 7</td>
									<td class="bg-purple">Oral Presentation 3</td>
									<td class="bg-purple">Board of Delegates<br>(평의원회)</td>
								</tr>
								<tr>
									<td>12:00-13:00</td>
									<td colspan="5">Luncheon Symposium</td>
								</tr>
								<tr>
									<td>13:00-14:20</td>
									<td class="bg-pink" colspan="4">Poster Session 2 (Pine Room &amp; Sapphire 1, 3F)</td>
									<td class="bg-yellow" rowspan="3">PSG  Worksohp</td>
								</tr>
								<tr>
									<td>14:20-15:10</td>
									<td class="bg-yellow">Plenary    Lecture 4<br>Stroke</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
								</tr>
								<tr>
									<td>15:10~16:40</td>
									<td class="bg-blue">Scientifc Session 8</td>
									<td class="bg-blue">Scientifc Session 9</td>
									<td class="bg-blue">Scientifc    Session 10<br>(Korean Society of Neurologists)</td>
									<td class="bg-purple">Oral Presentation 4</td>
								</tr>
								<tr>
									<td>16:40~17:00</td>
									<td class="bg-green">Closing    Ceremony</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
								</tr>
							</tbody> -->
						</table>
					</div>
				</div>
				<!-- <div class="sub-tab-con js-tab-con" style="display: block;">
					<div class="table-wrap scroll-x touch-help">
						<table class="cst-table pag-table">
							<colgroup>
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
							</colgroup>
							<thead>
								<tr>
									<th>Time Place</th>
									<th>Room A<br><span class="help-text">(Crystal 1+2, 2F)</span></th>
									<th>Room B<br><span class="help-text">(Crystal 3, 2F)</span></th>
									<th>Room C<br><span class="help-text">(Emerald Room, 2F)</span></th>
									<th>Room D<br><span class="help-text">(Sapphire 2+3, 3F)</span></th>
									<th>Room E<br><span class="help-text">(Sapphire 4, 3F)</span></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>08:00-09:00</td>
									<td colspan="4">Registration</td>
									<td rowspan="9">　</td>
								</tr>
								<tr>
									<td>09:00-09:30</td>
									<td class="bg-green">Opening Ceremony</td>
									<td colspan="3" rowspan="2">　</td>
								</tr>
								<tr>
									<td>09:30-10:20</td>
									<td class="bg-orange">Plenary    Lecture 1<br>Myung's Memorial Lecture</td>
								</tr>
								<tr>
									<td>10:20-10:30</td>
									<td colspan="4">Break&nbsp;</td>
								</tr>
								<tr>
									<td>10:30~12:00</td>
									<td class="bg-blue">Scientific Session 1</td>
									<td class="bg-blue">Scientific Session 2</td>
									<td class="bg-blue">Scientific Session 3</td>
									<td class="bg-purple">Oral Presentation 1</td>
								</tr>
								<tr>
									<td>12:00-13:00</td>
									<td colspan="4">Luncheon Symposium</td>
								</tr>
								<tr>
									<td>13:00-14:20</td>
									<td class="bg-pink" colspan="4">Poster Session 1 (Pine Room &amp; Sapphire 1, 3F)</td>
								</tr>
								<tr>
									<td>14:20-15:10</td>
									<td class="bg-orange">Plenary    Lecture 2<br>Dementia</td>
									<td class="bg-green2" rowspan="2">EANF Session</td>
									<td>　</td>
									<td>　</td>
								</tr>
								<tr>
									<td>15:10~16:40</td>
									<td class="bg-blue">Scientific Session 4</td>
									<td class="bg-blue">Scientific Session 5</td>
									<td class="bg-purple">Oral Presentation 2</td>
								</tr>
								<tr>
									<td>17:00-18:00</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
									<td class="bg-purple">Meeting of    Department <br>Chairs of Teaching Hospitals<br>(수련과장회의)</td>
								</tr>
								<tr>
									<td>&nbsp; 18:00~</td>
									<td class="bg-green" colspan="2">Networking Dinner</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
				<div class="sub-tab-con js-tab-con">
					<div class="table-wrap scroll-x touch-help">
						<table class="cst-table pag-table">
							<colgroup>
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
								<col style="width: calc(100% / 6);">
							</colgroup>
							<thead>
								<tr>
									<th>Time Place</th>
									<th>Room A<br><span class="help-text">(Crystal 1+2, 2F)</span></th>
									<th>Room B<br><span class="help-text">(Crystal 3, 2F)</span></th>
									<th>Room C<br><span class="help-text">(Emerald Room, 2F)</span></th>
									<th>Room D<br><span class="help-text">(Sapphire 2+3, 3F)</span></th>
									<th>Room E<br><span class="help-text">(Sapphire 4, 3F)</span></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td>09:30-10:20</td>
									<td class="bg-orange">Presidential    Lecture 3<br>Headaches&nbsp;</td>
									<td>　</td>
									<td>　</td>
									<td rowspan="3">　</td>
									<td rowspan="2">　</td>
								</tr>
								<tr>
									<td>10:20-10:30</td>
									<td colspan="3">Break&nbsp;</td>
								</tr>
								<tr>
									<td>10:30~12:00</td>
									<td class="bg-blue">Scientific Session 6</td>
									<td class="bg-blue">Scientific Session 7</td>
									<td class="bg-purple">Oral Presentation 3</td>
									<td class="bg-purple">Board of Delegates<br>(평의원회)</td>
								</tr>
								<tr>
									<td>12:00-13:00</td>
									<td colspan="5">Luncheon Symposium</td>
								</tr>
								<tr>
									<td>13:00-14:20</td>
									<td class="bg-pink" colspan="4">Poster Session 2 (Pine Room &amp; Sapphire 1, 3F)</td>
									<td class="bg-yellow" rowspan="3">PSG&nbsp; Workshop</td>
								</tr>
								<tr>
									<td>14:20-15:10</td>
									<td class="bg-yellow">Plenary    Lecture 4<br>Stroke</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
								</tr>
								<tr>
									<td>15:10~16:40</td>
									<td class="bg-blue">Scientific Session 8</td>
									<td class="bg-blue">Scientific Session 9</td>
									<td class="bg-blue">Scientific    Session 10<br>(Korean Society of Neurologists)</td>
									<td class="bg-purple">Oral Presentation 4</td>
								</tr>
								<tr>
									<td>16:40~17:00</td>
									<td class="bg-green">Closing    Ceremony</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
									<td>　</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div> -->
			</div>
    </article>
@endsection

@section('addScript')

@endsection
