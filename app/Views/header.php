<!DOCTYPE html>
<head>
    <title>ABCD Hardware</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo base_url('css/style.css') ?>" rel="stylesheet">
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<header>
    <div class="header-container">
        <div class="header-h2">
            <div class="row">
                <div class="col-6">
                    <h2>ABCD HARDWARE</h2>
                </div>
            </div>
        </div>
        <div id="bgSlider" class="carousel slide" data-bs-ride="carousel">

            <div class="carousel-inner">

                <div class="carousel-item active">
                    <div class="bg-image1"></div>
                </div>

                <div class="carousel-item">
                    <div class="bg-image2"></div>
                </div>

                <div class="carousel-item">
                    <div class="bg-image3"></div>
                </div>

            </div>

            <button class="carousel-control-prev" type="button"
                data-bs-target="#bgSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button"
                data-bs-target="#bgSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</header>