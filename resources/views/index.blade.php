<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #74b9ff, #a29bfe);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .container {
      background: white;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      width: 350px;
      text-align: center;
    }
    h1 { color: #2d3436; margin-bottom: 20px; }
    label { text-align: left; font-weight: bold; margin-bottom: 5px; color: #2d3436; display: block; }
    input {
      padding: 10px; border: 1px solid #ccc; border-radius: 5px;
      margin-bottom: 15px; width: 100%;
    }
    button {
      background: #0984e3; color: white; padding: 10px; border: none;
      border-radius: 5px; font-size: 16px; cursor: pointer; width: 100%;
    }
    button:hover { background: #0652DD; }
  </style>

</head>
<body>
  <center>
    <h1>Contact Form</h1>

    <form action="/submit" method="POST">
     
      @csrf

      <label for="name">Name</label>
      <input type="text" id="name" name="name">

      <br><br>

      <label for="email">Email</label>
      <input type="email" id="email" name="email">

      <br><br>

      <label for="phone">Contact Number</label>
      <input type="number" id="phone" name="phone">

      <br><br>

      @if(isset($error1))
        <b> <p style="color:red;">{{ $error1 }}</p> </b>
      @endif

      @if(isset($error2))
        <b><p style="color:red;">{{ $error2 }}</p> </b>
      @endif

      @if(isset($error3))
        <b><p style="color:red;">{{ $error3 }}</p></b>
      @endif

      @if(isset($name))
        <b><p style="color:green;">{{ $name }}</p></b>
      @endif

      @if(isset($email))
        <b><p style="color:green;">{{ $email }}</p></b>
      @endif

      @if(isset($contact))
        <b><p style="color:green;">{{ $contact }}</p></b>
      @endif



      <button type="submit">Send Message</button>
    </form>
  </center>
</body>
</html>
