<fieldset>
    <legend class="hide">Sign-Up</legend>
    <div class="sub-tit-wrap">
        <h3 class="sub-tit font-sebang">Use of Your Personal Information</h3>
    </div>
    <div class="term-wrap">
        <div class="term-conbox">
            <ol class="list-type">
                <li>
                    <span>Purpose</span>
                    <ul class="list-type list-type-bar">
                        <li>Korean Neurological Association provides an online pre-registration service for its conference (hereafter referred to as ICKNA 2026). Based on the personal information you provide, you will be able to register for the conference and complete the payment of your registration fee.</li>
                    </ul>
                </li>
                <li>
                    <span>Collecting Your Personal Information</span>
                    <ul class="list-type list-type-bar">
                        <li>The Republic of Korean Neuroscience Association requires you to provide personal information in order to complete online pre-registration.</li>
                        <li>You will be asked to enter your name, ID (e-mail address), password, title, position, and department.</li>
                    </ul>
                </li>
                <li>
                    <span>Storing of Your Personal Information</span>
                    <ul class="list-type list-type-bar">
                        <li>The Republic of Korean Neuroscience Association will store your personal information to provide useful services, including conference updates and newsletters</li>
                    </ul>
                </li>
            </ol>
        </div>
        <div class="checkbox-wrap cst text-center">
            <label for="agree1" class="checkbox-group">
                <input type="checkbox" name="agree1" id="agree1" value="Y">I agree to the collection and use of my personal information.
            </label>
        </div>
    </div>


</fieldset>

@section('reg-script')
    <script>
        $(document).on('submit', form, function() {
            if(!$('#agree1').is(':checked')) {
                alert('Please check ‘I agree.’ box to agree to the use of my personal information.');
                return false;
            }

            boardSubmit();
        });
    </script>
@endsection