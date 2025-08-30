<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="Tooplate">

    <title>@yield('title', 'Waso Strategy - Bootstrap 5 HTML Template')</title>

    <!-- CSS FILES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Local CSS Files -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/tooplate-waso-strategy.css') }}" rel="stylesheet">

    
</head>



<header class="site-header">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-3 col-md-5 col-7">
                <p class="text-white mb-0">
                    <i class="bi-clock site-header-icon me-2"></i>
                    Mon-Fri 10:00-19:00
                </p>
            </div>

            <div class="col-lg-2 col-md-3 col-5">
                <p class="text-white mb-0">
                    <a href="tel: 240-480-9600" class="text-white">
                        <i class="bi-telephone site-header-icon me-2"></i>
                        240-480-9600
                    </a>
                </p>
            </div>

            <div class="col-lg-3 col-md-3 col-12 ms-auto">
                <select class="form-class" name="language">
                    <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
                    <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>French</option>
                </select>
            </div>

        </div>
    </div>
</header>

<nav class="navbar navbar-expand-lg bg-white shadow-lg">
    <div class="container">

        <a href="#" class="navbar-brand d-flex align-items-center">
            <img src="{{ asset('assets/images/erim_logo.png') }}" alt="Waso Strategy Logo" class="logo me-2" style="height: 40px; width: auto;">

        </a>


        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_1"><small class="small-title"></small> Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_2"><small class="small-title"></small> About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_3"><small class="small-title"></small> CEO Insight</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_4"><small class="small-title"></small> Reinsurance Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_5"><small class="small-title"></small> What We Deliver</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_6"><small class="small-title"></small> Why ERIM</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_7"><small class="small-title"></small> Our Focus</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_8"><small class="small-title"></small>Partner</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_9"><small class="small-title"></small>Global Presence</a>
                </li>


                <li class="nav-item">
                    <a class="nav-link click-scroll" href="#section_10"><small class="small-title"></small> Contact</a>
                </li>
            </ul>
        </div> <!-- Correct closing tag -->


    </div>
</nav>