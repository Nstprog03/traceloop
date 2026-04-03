<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
    <meta name="author" content="{{getAppName()}}"/>
    <link rel="icon" href="{{ asset(getAppFavicon()) }}" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1"/>

    <!-- META ============== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- OG -->
    <meta name="robots" content="index, follow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="//fonts.googleapis.com">
    <link rel="preconnect" href="//fonts.gstatic.com" crossorigin>
    <link
        href="//fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
          integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>


    <link href="{{ asset('css/front-third-party.css') }}" rel="stylesheet" type="text/css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/front-pages.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap-datepicker/bootstrap-datepicker.css') }}">

    <!-- Document Title ===================== -->
    <title>@yield('front-title') | {{ getAppName() }}</title>



    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo asset('assets/css/custom.css')?>" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <!--script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script-->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    
    <style>
        .sub_question { background: #fafafa; padding: 10px 20px; margin: 10px 0px; }
        .main_question { background: #e9e9e9; padding: 15px; border-radius: 5px; }
        .action_btn { font-size: 18px; cursor: pointer; padding: 15px 10px; border-radius: 25px; }
        i.fa.fa-trash { color: #dc3545 }
        i.fa.fa-copy { color: #d39e00 }
        .btn-primary:hover{
            background: linear-gradient(117.85deg, #fe8065 0%, #f74d6c 100%);

        }
    </style>
    @livewireStyles
    @stack('css-style')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>
    <script>
        $(document).ready(function() {
            $(document).on("change", 'input[type="radio"]', function() {
                var value = $(this).val();
                // console.log(value);
                // if (value === 'yes' || value === 'no') {
                //     $('.message').show();
                // } else {
                //     $('.message').hide();
                // }
                // if (value === 'yes') {
                //     $('.messageYes').show();
                //     $('.messageNo').hide();
                // } else if (value === 'no') {
                //     $('.messageYes').hide();
                //     $('.messageNo').show();
                // }
            });

            $('.text-to-speech-btn').on('click', function () {
                var questionText = $(this).data('question');
                console.log("Question Text:", questionText); // Debugging statement
                speak(questionText);
            });

            function speak(text) {
                var synth = window.speechSynthesis;
                var utterance = new SpeechSynthesisUtterance(text);
                synth.speak(utterance);
            }
        });
    </script>
</head>
<body>

        <main class="py-4">
            <div class="container">
                <div class="row justify-content-center">
                    @yield('front-content')
                </div>
            </div>
        </main>

        
    @livewireScripts
    @stack('js-scripts')
</body>
</html>
