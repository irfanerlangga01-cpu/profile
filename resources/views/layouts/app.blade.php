<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | My Personal Website</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .site-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 40px;
            background-color: #ffffff;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .main-nav ul {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            gap: 25px;
        }

        .main-nav a {
            text-decoration: none;
            color: #007bff;
            font-size: 16px;
            padding: 5px 0;
        }

        .main-nav a.active {
            font-weight: bold;
            color: #0056b3;
        }

        .main-nav a:hover {
            text-decoration: underline;
        }

        .user-profile {
            font-weight: bold;
        }

        .content-area {
            padding: 40px;
            text-align: center;
            flex: 1;
        }

        .content-area h1 {
            font-size: 28px;
            margin-bottom: 50px;
        }

        .page-content {
            text-align: left;
            max-width: 800px;
            margin: 0 auto;
        }

        .page-content h2 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #000;
        }

        .page-content p {
            font-size: 16px;
            line-height: 1.6;
            color: #555;
        }

        .site-footer {
            background-color: #f1f1f1;
            text-align: center;
            padding: 20px 40px;
            border-top: 1px solid #e0e0e0;
            margin-top: auto;
            width: 100%;
            box-sizing: border-box;
        }

        .site-footer p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>

<body>
    @include('layouts.header')
    <main class="content-area">
        @yield('content')
    </main>
    @include('layouts.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
