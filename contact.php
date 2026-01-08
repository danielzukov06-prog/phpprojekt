<!DOCTYPE html>
<html lang="et">
<head>
  <meta charset="UTF-8">
  <title>Kontakt</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

  <style>
    #map {
      width: 100%;
      height: 300px;
      margin-bottom: 30px;
      border: 0;
    }
    .social ul {
      list-style: none;
      padding: 0;
    }
    .social ul li {
      display: inline-block;
      margin-right: 10px;
    }
    .social ul li a {
      font-size: 20px;
      color: #333;
    }
  </style>
</head>
<body>

<div id="contact">
  <div class="container">

    <!-- Google Maps -->
    <iframe
      id="map"
      src="https://www.google.com/maps?q=Posti%2012%20Haapsalu&t=&z=15&ie=UTF8&iwloc=&output=embed"
      allowfullscreen>
    </iframe>

    <div class="row">
      <!-- Kontaktivorm -->
      <div class="col-md-8">
        <div class="section-title">
          <h2>Saa Meiega Ühendust</h2>
          <p>Palun täitke allolev vorm, et meile e-kiri saata.</p>
        </div>

        <form method="post" action="">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <input type="text" name="name" class="form-control" placeholder="Nimi" required>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
              </div>
            </div>
          </div>

          <div class="form-group">
            <textarea name="message" class="form-control" rows="4" placeholder="Sõnum" required></textarea>
          </div>

          <button type="submit" class="btn btn-primary btn-lg">Saada Sõnum</button>
        </form>
      </div>

      <!-- Kontaktinfo -->
      <div class="col-md-3 col-md-offset-1 contact-info">
        <div class="contact-item">
          <h4>Kontakti Info</h4>
          <p><strong>Aadress</strong><br>Posti 12, Haapsalu, 95604</p>
        </div>

        <div class="contact-item">
          <p><strong>Telefon</strong><br>+372 5678 433</p>
        </div>

        <div class="contact-item">
          <p><strong>Email</strong><br>info@scrolllock.com</p>
        </div>
      </div>
    </div>

    <!-- Sotsiaalmeedia -->
    <div class="row">
      <div class="col-md-12">
        <div class="social text-center">
          <ul>
            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
            <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
            <li><a href="#"><i class="fa fa-youtube"></i></a></li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>
