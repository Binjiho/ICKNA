@extends('layouts.web-layout')

@section('addStyle')
@endsection

@section('contents')
    <article class="sub-contents">
        <div class="page-tit-wrap inner-layer">
            <h3 class="page-tit">Submission Guideline</h3>
        </div>
        <div class="sub-conbox inner-layer">
            <div class="sub-tit-wrap">
                <h3 class="sub-tit">Abstract Submission</h3>
            </div>
            <p>
                The ICKNA 2026 Organizing Committee cordially invites you to submit abstracts for ICKNA 2026 Oral Presentation or Poster. All congress abstracts must be submitted online via the "Online Submission System”. Submitted abstracts will be reviewed by the Scientific Committee. Abstract submission does not constitute registration for the symposium and presenters are required to register for the conference separately. Please read the guidelines carefully before submitting your abstract.
            </p>
            <div class="btn-wrap text-center">
                <a href="{{ route('abstracts.regist') }}" class="btn btn-type1 color-type4">Go to Abstract Submission <span class="arrow"><img src="/assets/image/sub/ic_btn_arr.png" alt=""></span></a>
            </div>
            <div class="sub-tit-wrap">
                <h3 class="sub-tit">Important Dates</h3>
            </div>
            <div class="abs-dates-wrap">
                <ul class="abs-dates">
                    <li>
                        <p>
                            Abstract<br>Submission Deadline
                            <!-- <strong class="date">September 30 (Tue), 2026</strong> -->
							<strong class="date">August 31(Mon), 2026 </strong>
                        </p>
                        <span class="icon"><img src="/assets/image/sub/ic_abs_dates01.png" alt=""></span>
                    </li>
                    <li>
                        <p>
                           Notification of Abstract Acceptance
                            <!-- <strong class="date">September 30 (Tue), 2026</strong> -->
							<strong class="date">September 20(Sun), 2026 </strong>
                        </p>
                        <span class="icon"><img src="/assets/image/sub/ic_abs_dates02.png" alt=""></span>
                    </li>
                    <!-- <li>
                        <p>
                            Deadline for<br>Presenter Registration
                    							<strong class="date">TBD</strong>
                        </p>
                        <span class="icon"><img src="/assets/image/sub/ic_abs_dates03.png" alt=""></span>
                    </li> -->
                </ul>
                <p class="help-text mt-10">* Authors may edit and modify submitted abstracts until the submission deadline.</p>
            </div>
            <div class="sub-tit-wrap">
                <h3 class="sub-tit">Steps for Submission</h3>
            </div>
            <div class="abs-step-wrap">
                <ul class="abs-step js-scroll-event">
                    <li class="ani3-01">
                        <span class="icon"><img src="/assets/image/sub/ic_abs_step01.png" alt=""></span>
                        <p>
                            <strong>
                                <span>Step 1</span> <br>
                                Sign-up or Log in
                            </strong>
                            If you are already signed-up on this website, you can use the account for your abstract submission.
                        </p>
                    </li>
                    <li class="ani3-02">
                        <span class="icon"><img src="/assets/image/sub/ic_abs_step02.png" alt=""></span>
                        <p>
                            <strong>
                                <span>Step 2</span> <br>
                                Submit your abstract
                            </strong>
                            Fill out authors and abstract information and save button.
                        </p>
                    </li>
                    <li class="ani3-03">
                        <span class="icon"><img src="/assets/image/sub/ic_abs_step03.png" alt=""></span>
                        <p>
                            <strong>
                                <span>Step 3</span> <br>
                                Confirmation Letter
                            </strong>
                            After your abstract submission, a confirmation letter will be sent to you via e-mail.
                        </p>
                    </li>
                    <li class="ani3-04">
                        <span class="icon"><img src="/assets/image/sub/ic_abs_step04.png" alt=""></span>
                        <p>
                            <strong>
                                <span>Step 4</span> <br>
                                My Page
                            </strong>
                            To review or modify your submitted abstracts, Visit 'My Page' until the submission deadline.
                        </p>
                    </li>
                    <li class="ani3-05">
                        <span class="icon"><img src="/assets/image/sub/ic_abs_step05.png" alt=""></span>
                        <p>
                            <strong>
                                <span>Step 5</span> <br>
                                Acceptance Notification
                            </strong>
                            An acceptance Notification will be sent to you via e-mail.
                        </p>
                    </li>
                </ul>
            </div>
            <div class="sub-tit-wrap">
                <h3 class="sub-tit">Presentation Type</h3>
            </div>
            <div class="abs-type-wrap">
                <div class="abs-type">
                    <div>
                        <span class="icon"><img src="/assets/image/sub/ic_abs_type01.png" alt=""></span>
                        <p><strong>Oral Presentation</strong>Direct presentation by the author</p>
                    </div>
                    <div>
                        <span class="icon"><img src="/assets/image/sub/ic_abs_type02.png" alt=""></span>
                        <p><strong>Poster</strong>Exhibition of research posters</p>
                    </div>
                </div>
                <p class="help-text mt-10">* Authors may choose their presentation preference. However, the Scientific Committee will make the final decision after review.</p>
            </div>
            <div class="sub-tit-wrap">
                <h3 class="sub-tit">Abstract Topic</h3>
            </div>
            <div class="abs-topic-wrap">
                <p class="help-text mb-10">* Submitted abstracts will be reviewed by the Scientific Committee according to the topics.</p>
                <ul class="abs-topic">
                    <li>Cerebrovascular Disease</li>
					<li>Neuromuscular and Autonomic Disorders</li>
					<li>Epilepsy</li>
					<li>Dementia</li>
					<li>Movement Disorders</li>
					<li>Neuroscience</li>
					<li>Neuro-ophthalmology / Neuro-otology</li>
					<li>Headache / Pain</li>
					<li>Sleep</li>
					<li>Multiple Sclerosis and Neuroimmunology</li>
					<li>Neuroinfections and Neurology of Systemic Diseases</li>
					<li>other</li>
                </ul>
            </div>
            <div class="sub-tit-wrap">
                <h3 class="sub-tit">Submission Guidelines</h3>
            </div>
            <ul class="list-type list-dot-num">
                <li>Abstracts should be no more than 300 words. Word count only includes the text body of your abstract.</li>
                <li>All abstracts should be written in English, including the title, abstract text, names of the authors, affiliations.</li>
                <li>Authors may edit and modify submitted abstracts until the submission deadline. It is the responsibility of the authors to ensure the accuracy of the abstract. There will be no additional editing after the deadline.</li>
                <li>A confirmation of the receipt of abstract will be automatically sent to the submitter, presenting author and corresponding author by e-mail upon completion of on-line submission. The contact details you provide must coincide with those of the presenting author and corresponding author, otherwise the presenter will not receive important information about the allocated session(s).</li>
                <li>The right to publish your abstract is granted to the ICKNA 2026 Organizing Committee.</li>
            </ul>
            <div class="sub-tit-wrap">
                <h3 class="sub-tit">Structure</h3>
            </div>
            <ul class="list-type list-dot-num">
                <li>
                    An acceptable structure of an abstract must consist of the following components:
                    <div class="table-wrap touch-help scroll-x">
                        <table class="cst-table text-left">
                            <colgroup>
                                <col style="width: 20%">
                                <col style="width: 80%">
                            </colgroup>
                            <tbody>
                            <tr>
                                <th>Background/Aim</th>
                                <td>A statement of the hypothesis or research question.</td>
                            </tr>
                            <tr>
                                <th>Methods</th>
                                <td>An explanation of the study design and experimental methods used.</td>
                            </tr>
                            <tr>
                                <th>Results</th>
                                <td>A concise summary of the major findings of the experiment or study. Sufficient data must be provided to permit evaluation by the reviewers and public reading of the abstract. Statements such as “the data will be discussed” are not acceptable.</td>
                            </tr>
                            <tr>
                                <th>Conclusions</th>
                                <td>Summary of the overall findings and the importance of the study.</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </li>
                <li>Corresponding author's contact details: E-mail address</li>
                <li>Name(s) of presenting author and co-authors: First name(s) or initials of first name(s), family name (e.g. Sam Lee).</li>
                <li>Affiliation details of all authors: Department, institution/hospital, city and country. Affiliation(s) should be annotated by superscript numbers.</li>
            </ul>
            <!-- <div class="sub-tit-wrap">
                <h3 class="sub-tit">Tables, Graphs and Images</h3>
            </div>
            <ul class="list-type list-dot-num">
                <li>The submitter is allowed to upload a maximum of two items, which can be tables, graphs, or images.</li>
                <li>The maximum file size of each graph/image is 500 KB.</li>
                <li>The maximum pixel size of the graph/image is 800(w) x 800(h) pixel.</li>
                <li>You may upload graphs in JPG, GIF and PNG format.			</li>
            </ul> -->
            <div class="sub-tit-wrap">
                <h3 class="sub-tit">Notification of Abstract Acceptance</h3>
            </div>
            <ul class="list-type list-dot-num">
                <li>All submitted abstracts will be reviewed by the Scientific Committee according to standard review procedures.</li>
                <li>Notification of Abstract Acceptance will be sent by e-mail to corresponding and presenting authors by September 20(Sun), 2026</li>
            </ul>
            <div class="sub-tit-wrap">
                <h3 class="sub-tit">Withdrawal of Abstracts</h3>
            </div>
            <ul class="list-type list-dot-num">
                <li>The presenting author must register for the meeting during the pre-registration period. If the presenting author does not complete registration with full payment by September 30 (Wed.), 2026, the abstract will be withdrawn.</li>
                <li>If you wish to withdraw your abstract, please notify us via email by August 31 (Mon.), 2026 at <a href="mailto:info@ickna.or.kr" class="link">info@ickna.or.kr</a>, stating the title and abstract number to be withdrawn.</li>
            </ul>
        </div>
    </article>
@endsection

@section('addScript')

@endsection
