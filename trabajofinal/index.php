<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ilprato</title>
    <link rel="icon" sizes="192x192" href="imagenes/logo.JPG" style="border-radius:25px;">
    <link rel="stylesheet" href="css/boostrapc.css">
    <link href="css/styles.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/slick.css" type="text/css" /> 
    <link rel="stylesheet" href="css/templatemo-style.css">
</head>

<body>
<video autoplay muted loop id="bg-video">
        <source src="video/ilpratovideo.mp4" type="video/mp4">
    </video>
    <div class="page-container">
      <div class="container-fluid">
        <div class="row">
          <div class="col-xs-12">
            <div class="cd-slider-nav ">
              <nav class="navbar navbar-expand-lg" id="tm-nav" style="height: 90px; top:20px;">
                <a class="navbar-brand" href="index.php"><img src="imagenes/logo.jpg" style="border-radius:45px; height:80px; width:80px;"></a>
                  <button class="navbar-toggler bg-success" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-supported-content" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon "></span>
                  </button>
                  <div class="collapse navbar-collapse bg-dark h-90" id="navbar-supported-content" >
                    <ul class="navbar-nav mb-3 mb-lg-0 text-dark " style="border-radius:20px; background-color:#3D5D30;height:80px;">
                      <li class="nav-item text-white">
                        <a class="nav-link text-black" aria-current="page" href="index.php" data-no="1" style="font-weight:bolder;">Inicio</a>
                        
                      </li>
                      
                      <li class="nav-item">
                        <a class="nav-link text-black" href="sobre_nosotros.php" data-no="2"style="font-weight:bolder;">Nosotros</a>
                        
                      </li>
                      <li class="nav-item">
                        <a class="nav-link text-black" href="productosloov.php" data-no="2"style="font-weight:bolder;">Productos</a>
                        
                      </li>
                      <li class="nav-item">
                        <a class="nav-link text-black" href="contacto.php" data-no="4"style="font-weight:bolder;">Contáctenos</a>
                        
                      </li>
                      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  </div>
              </nav>
            </div>
          </div>          
        </div>        
      </div>      <br><br>
      <div class="container-fluid tm-content-container">
        <ul class="cd-hero-slider mb-0 py-5">
          <li class="px-3" data-page-no="1">
            <div class="page-width-1 page-left">
              <div class="d-flex position-relative tm-border-top tm-border-bottom intro-container">
                <div class="intro-left tm-bg-dark text-white">
                  <h2 class="mb-4">Bienvenido a Ilprato</h2>
                  <p class="mb-4">
                  La empresa Ilprato es una iniciativa creada para el sector agrícola en el ámbito comercial, brindándoles a los agricultores la posibilidad de visibilizar sus productos, venderlos, transportarlos. Se pretende crear un sistema de información para comercializar los productos, pero no solo ellos se verán beneficiados sino también cada persona del sector urbano porque ellos mismos escogerán el tipo de producto que esté dispuestos a comprar ofreciéndoles domicilio incluido.</p>
                 </div>
                <div class="intro-right">
                </div>
                <div class="circle intro-circle-1"></div>
                <div class="circle intro-circle-2"></div>
                <div class="circle intro-circle-3"></div>
                <div class="circle intro-circle-4"></div>
              </div>
              <div class="text-center">
                <a href="productosloov.php" data-page-no="2" class="btn btn-white tm-intro-btn tm-page-link text-white" style="background-color:#3D5D30;">
                  Ver Productos
                </a>
              </div>            
            </div>            
          </li>
</div>

<div id="loader-wrapper">            
    <div id="loader"></div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
  </div>  
  <script src="js/jquery-3.5.1.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/slick.js"></script>
  <script src="js/templatemo-script.js"></script>

  <?php include("includes/footer.php") ?>
</body>





</html>