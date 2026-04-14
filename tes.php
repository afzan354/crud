<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
</head>

<body>

    <style>
        @media (max-width: 768px) {
            .responsive-grid-box {
                min-height: 120px !important;
                height: auto !important;
            }
        }
    </style>

    <div class="container-fluid min-vh-100 d-flex flex-column justify-content-center">
        <div class="row g-1 mb-2">
            <div class="col-12 col-md-2">
                <div class="p-3 rounded h-100 bg-primary text-white d-flex flex-column align-items-center justify-content-center responsive-grid-box" style="min-height: calc(83.33333333333334vh - 6px);">
                    <span class="fw-bold">col-md-2</span>
                    <small class="text-white-50 d-block d-md-none">(Mobile: col-12)</small>
                </div>
            </div>
            <div class="col-12 col-md-9">
                <div class="p-3 rounded h-100 bg-success text-white d-flex flex-column align-items-center justify-content-center responsive-grid-box" style="min-height: calc(83.33333333333334vh - 6px);">
                    <span class="fw-bold">col-md-9</span>
                    <small class="text-white-50 d-block d-md-none">(Mobile: col-12)</small>
                </div>
            </div>
            <div class="col-12 col-md-1">
                <div class="p-3 rounded h-100 bg-warning text-dark d-flex flex-column align-items-center justify-content-center responsive-grid-box" style="min-height: calc(83.33333333333334vh - 6px);">
                    <span class="fw-bold">col-md-1</span>
                    <small class="text-white-50 d-block d-md-none">(Mobile: col-12)</small>
                </div>
            </div>
        </div>
        <div class="row g-1 mb-2">
            <div class="col-12 col-md-12">
                <div class="p-3 rounded h-100 bg-danger text-white d-flex flex-column align-items-center justify-content-center responsive-grid-box" style="min-height: calc(16.666666666666664vh - 6px);">
                    <span class="fw-bold">col-md-12</span>
                    <small class="text-white-50 d-block d-md-none">(Mobile: col-12)</small>
                </div>
            </div>
        </div>
    </div>
    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>