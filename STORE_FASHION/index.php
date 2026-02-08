<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>FASHION STORE</title>

    
    <link href="css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/animate.css">
	<link href="css/animate.min.css" rel="stylesheet"> 
	<link href="css/estilo.css" rel="stylesheet">	
    
  </head>
  <body>	
	<header id="header">
        <nav class="navbar navbar-default navbar-static-top" role="banner">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                   <div class="navbar-brand">
						<a href="index.php"><h1>Bienvenidos...</h1></a>
					</div>
                </div>				
                <div class="navbar-collapse collapse">							
					<div class="menu">
						<ul class="nav nav-tabs" role="tablist">
							<li role="presentation"><a href="index.php" class="active">Inicio</a></li>
							<li role="presentation"><a href="inicio.php">Crud</a></li>
							<li role="presentation"><a href="catalogo.php">Catalogo</a></li>
							<li role="presentation"><a href="contactanos.php">Contactanos</a></li>	
							<li role="presentation"><a href="MER.php">MER</a></li>	
							<li role="presentation"><a href="https://drive.google.com/drive/folders/1BeRL7BUFIhHTA9JBOuGgYkzsKcR8Dk-7">Bitacoras</a></li>				
							<li role="presentation"><a href="informe.php"> Informe Proyecto</a></li>
						</ul>
					</div>
				</div>		
            </div>
        </nav>	
    </header>
	
	<div class="slider">		
		<div id="about-slider">
			<div id="carousel-slider" class="carousel slide" data-ride="carousel">
				
				<ol class="carousel-indicators visible-xs">
					<li data-target="#carousel-slider" data-slide-to="0" class="active"></li>
					<li data-target="#carousel-slider" data-slide-to="1"></li>
					<li data-target="#carousel-slider" data-slide-to="2"></li>
				</ol>

				<div class="carousel-inner">
					<div class="item active">						
						<img src="img/0.jpg" class="img-responsive" alt=""> 
						<div class="carousel-caption">
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.3s">								
								<h2><span>FASHION STORE</span></h2>
							</div>
							<div class="col-md-10 col-md-offset-1">
								<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.6s">								
									<p>Tu tienda de moda</p>
								</div>
							</div>
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.9s">								
								<form class="form-inline">
									<div class="form-group">
										<button type="livedemo" name="Promociones" class="btn btn-primary btn-lg" required="required">Promociones</button>
									</div>
									<div class="form-group">
										<button type="getnow" name="Descuentos" class="btn btn-primary btn-lg" required="required">Descuentos</button>
									</div>
								</form>
							</div>
						</div>
				    </div>
			
				    <div class="item">
						<img src="img/0.jpg" class="img-responsive" alt=""> 
						<div class="carousel-caption">
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="1.0s">								
								<h2>MODAS</h2>
							</div>
							<div class="col-md-10 col-md-offset-1">
								<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.6s">								
									<p>Segun tu ocasion</p>
								</div>
							</div>
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="1.6s">								
								<form class="form-inline">
									<div class="form-group">
										<button type="Clasico" name="purchase" class="btn btn-primary btn-lg" required="required">CLasico</button>
									</div>
									<div class="form-group">
										<button type="Elegante" name="subscribe" class="btn btn-primary btn-lg" required="required">Elegante</button>
									</div>
								</form>
							</div>
						</div>
				    </div> 
				    <div class="item">
						<img src="img/0.jpg" class="img-responsive" alt=""> 
						<div class="carousel-caption">
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.3s">								
								<h2>Descuentos</h2>
							</div>
							<div class="col-md-10 col-md-offset-1">
								<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.6s">								
									<p>Nuestras mejores promociones</p>
								</div>
							</div>
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.9s">								
								<form class="form-inline">
									<div class="form-group">
										<button type="livedemo" name="15 %" class="btn btn-primary btn-lg" required="required">15 %</button>
									</div>
									<div class="form-group">
										<button type="getnow" name="20 %" class="btn btn-primary btn-lg" required="required">20 %</button>
									</div>
								</form>
							</div>
						</div>
				    </div> 
				</div>
				
				<a class="left carousel-control hidden-xs" href="#carousel-slider" data-slide="prev">
					<i class="fa fa-angle-left"></i> 
				</a>
				
				<a class=" right carousel-control hidden-xs"href="#carousel-slider" data-slide="next">
					<i class="fa fa-angle-right"></i> 
				</a>
			</div> 
		</div>
	</div>
	
	<div class="about">
		<div class="container">
			<div class="text-center">
				<h2>¿ QUIENES SOMOS ?</h2>
				<div class="col-md-10 col-md-offset-1">
					<p style="color:black;">Somos un grupo de jovenes que nos basamos en emprender con textiles y modas nacionales tanto internacionales 
						brindandole a la comunidad variedad de prendas y precios.</p>
				</div>
		
				<div class="col-md-6 col-sm-6 col-xs-6">
					<div class="btn-gamp"><a href="#">MAYOR</a></div>
				</div>
				<div class="col-md-6 col-sm-6 col-xs-6">
					<div class="gamp-btn"><a href="#">DETAL</a></div>
				</div>
				
			</div>	
		</div>			
	</div>
	<hr>
	
	<div class="services">
		<div class="container">
			<div class="text-center">
				<h2>PRESENTACION DE LA EMPRESA</h2>
			</div>
			<div class="col-md-3 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="300ms">
				<i class="fa fa-heart-o"></i>
				<h3>¿POR QUE SURGIMOS?</h3>
				<p style="color:black;">Dentro de nuestra industria colombiano surgimos con los fines de brindar las mejores texturas con una suprema economia.</p>
			</div>
			<div class="col-md-3 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="600ms">
				<i class="fa fa-cloud"></i>
				<h3>¿CUAL ES NUESTRO OBJETIVO?</h3>
				<p style="color:black;">Destacarnos como tienda de moda a nivel nacional e internacional.</p>
			</div>
			<div class="col-md-3 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="900ms">
				<i class="fa fa-book"></i>	
				<h3>MISION</h3>
				<p style="color:black;">Nuestra empresa se basa en ofrecer prendas de excelente calidad.</p>
			</div>
			<div class="col-md-3 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="1200ms">
				<i class="fa fa-gear"></i>	
				<h3>VISION</h3>
				<p style="color:black;">La tienda store universe fashion espera ser reconocida en el año 2030 como una de las mejores tiendas por calidad y variedad de nuestros precios</p>
			</div>
		</div>			
	</div>
	
	<section class="action">
		<div class="container">
			<div class="left-image hidden-xs">
				<h4>VALORES         ♥</h4> 
				<p style="color:black;">♥ RESPONSABILIDAD
				<p style="color:black;">♥ EMPRENDIMIENTO</p>
				<p style="color:black;">♥ CALIDAD</p>
				<p style="color:black;">♥ PUNTUALIDAD</p>
	       </p>
			</div>
			
		</div>
	</section>
	
	<div class="gallery">
		<div class="text-center">
			<h2>GALERIA</h2>
			<p style="color:black;">Marco de productos</p>
		</div>
		<div class="container">		
		<a href="pantalones.php">
				<div class="col-md-4">
				<figure class="effect-marley">
					<img src="img/80.jpg" alt="" class="img-responsive"/>
					<figcaption>
					<h4>PANTALONES</h4>
						<p>Elegancia y comodadidad</p>				
					</figcaption>			
				</figure>
			</div></a>
			<a href="camisas.php">
			<div class="col-md-4">
				<figure class="effect-marley">
					<img src="img/90.jpg" alt="" class="img-responsive"/>
					<figcaption>
						<h4>CAMISAS</h4>
						<p>Colores y diseños</p>				
					</figcaption>			
				</figure>
			</div></a>
			<a href="vestidos.php">
			<div class="col-md-4">
				<figure class="effect-marley">
					<img src="img/100.jpg" alt="" class="img-responsive"/>
					<figcaption>
						<h4>VESTIDOS</h4>
						<p>Gala y clasicos</p>				
					</figcaption>			
				</figure>
			</div></a>
		</div>
						
					</figcaption>			
				</figure>
			</div>
		</div>
	</div>
		
	<footer>
		<div class="container">
			<div class="col-md-4 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="300ms">
				<h4>Conocenos</h4>
				<p>Daniela Ocampo Sepulveda</p>
				<p>Nicol Dahiana Rojas Diaz</p>						
				<div class="contact-info">
					<ul>
						<li><i class="fa fa-home fa"></i> CALARCA - QUINDIO </li>
						<li><i class="fa fa-phone fa"></i> +57 3218283788</li>
						<li><i class="fa fa-envelope fa"></i> nicolrojas301@gmail.com</li>
					</ul>
				</div>
			</div>
			
			
			
			<div class="col-md-4 wow fadeInDown" data-wow-duration="1000ms" data-wow-delay="900ms">				
				<div class="">
					<h4>SOLICITUDES</h4>
					<p>Dejanos tu opinion</p>
					<div class="btn-gamp">		
						<input type="email" class="form-control"id="store_fashion1" placeholder="STORE FASHION">
					</div>
					<div class="btn-gamp">
						<a type="submit" class="btn btn-default">ENVIAR</a>
					</div>
				
			</div>
			
		</div>	
	</footer>
	
	<div class="sub-footer">
		<div class="container">
			<div class="social-icon">
				<div class="col-md-4">
					<ul class="social-network">
						<li><a href="https://www.canva.com/design/DAFIqaEcs4A/SWwnTHg8rSFOJ0ia62ZnSQ/view?utm_content=DAFIqaEcs4A&utm_campaign=designshare&utm_medium=link&utm_source=publishsharelink" class="fb tool-tip" title="Facebook"><i class="fa fa-facebook"></i></a></li>
						<li><a href="https://www.instagram.com/store.fashion.universe?r=nametag" class="ins tool-tip" title="Instagram"><i class="fa fa-instagram"></i></a></li>
                       
				</div>
			</div>
			
			<div class="col-md-4 col-md-offset-4">
				<div class="copyright">
					&copy; 2022 <a target="_blank"  title="Free Twitter Bootstrap WordPress Themes and HTML templates">Todos los derechos reservados
				</div>
                
			</div>						
		</div>				
	</div>
	
    
    <script src="js/jquery.js"></script>		
    
    <script src="js/bootstrap.min.js"></script>	
	<script src="js/wow.min.js"></script>
	<script>
	wow = new WOW(
	 {
	
		}	) 
		.init();
	</script>	
  </body>
</html>