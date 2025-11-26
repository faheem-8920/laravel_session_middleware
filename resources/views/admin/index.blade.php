<!-- <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Responsive Navbar</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    nav {
        background: #333;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px;
    }

    .logo {
        font-size: 22px;
        font-weight: bold;
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 25px;
    }

    nav ul li a {
        color: white;
        text-decoration: none;
        font-size: 16px;
        transition: 0.3s;
    }

    nav ul li a:hover {
        text-decoration: underline;
    }

    /* Hamburger Button */
    #menu-btn {
        display: none;
        font-size: 28px;
        cursor: pointer;
    }

    /* Responsive Styles */
    @media (max-width: 700px) {
        nav ul {
            display: none;
            flex-direction: column;
            width: 100%;
            background: #333;
            padding: 15px;
            margin-top: 10px;
        }

        nav input:checked ~ ul {
            display: flex;
        }

        #menu-btn {
            display: block;
        }
    }
</style>
</head>

<body>

<nav>
    <div class="logo">MyLogo</div>

    <label for="menu-toggle" id="menu-btn">☰</label>
    <input type="checkbox" id="menu-toggle" style="display:none;">

    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>

<hr>
<center>
<h1>Admin Page</h1>
</center>

@foreach($rec as $r)
<p>{{ $r->name}}</p>
<p>{{ $r->email}}</p>
<p>{{ $r->phone}}</p>
@endforeach
</body>
</html> -->

<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
        <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    nav {
        background: #333;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px;
    }

    .logo {
        font-size: 22px;
        font-weight: bold;
    }

    nav ul {
        list-style: none;
        display: flex;
        gap: 25px;
    }

    nav ul li a {
        color: white;
        text-decoration: none;
        font-size: 16px;
        transition: 0.3s;
    }

    nav ul li a:hover {
        text-decoration: underline;
    }

    /* Hamburger Button */
    #menu-btn {
        display: none;
        font-size: 28px;
        cursor: pointer;
    }

    /* Responsive Styles */
    @media (max-width: 700px) {
        nav ul {
            display: none;
            flex-direction: column;
            width: 100%;
            background: #333;
            padding: 15px;
            margin-top: 10px;
        }

        nav input:checked ~ ul {
            display: flex;
        }

        #menu-btn {
            display: block;
        }
    }
</style>
    </head>

    <body>
        <header>
            <nav>
    <div class="logo">MyLogo</div>

    <label for="menu-toggle" id="menu-btn">☰</label>
    <input type="checkbox" id="menu-toggle" style="display:none;">

    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
</nav>
        </header>

        <div class="container">
            <div class="row">
                @foreach($rec as $r)
                <div class="col-4">
                    <p>{{ $r->name}}</p>
                </div>
                <div class="col-4">
                    <p>{{ $r->email}}</p>
                </div>
                <div class="col-4">
                    <p>{{ $r->phone}}</p>
                </div>
                @endforeach
            </div>
        </div>



        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
