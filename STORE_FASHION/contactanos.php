<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title>FASHION STORE</title>

    
    <link href="css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/animate.css">
	<link href="css/animate.min.css" rel="stylesheet"> 
	<link href="css/estilo.css" rel="stylesheet" >	
    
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
						<a href="index.php"><h1>DIRECCION</h1></a>
					</div>
                </div>				
                <div class="navbar-collapse collapse">							
					<div class="menu">
						<ul class="nav nav-tabs" role="tablist">
							<li role="presentation"><a href="index.php">Inicio</a></li>
							<li role="presentation"><a href="services.php">Crud</a></li>
							<li role="presentation"><a href="catalogo.php">Catalogo</a></li>
							<li role="presentation"><a href="contactanos.php" class="active">Contactanos</a></li>
							<li role="presentation"><a href="MER.php">MER</a></li>	
							<li role="presentation"><a href="https://drive.google.com/drive/folders/1BeRL7BUFIhHTA9JBOuGgYkzsKcR8Dk-7">Bitacoras</a></li>					
						</ul>
					</div>
				</div>		
            </div>
        </nav>		
    </header>	
	<section class="contact-page">
        <div class="container">
            <div class="text-center">        
                <h2>AYUDANOS A MEJORAR</h2>
                <p>Contamos con tus opiniones y reclamos para mejorar dia a dia</p>
            </div> 
            <div class="row contact-wrap"> 
                <div class="status alert alert-success" style="display: none"></div>
                <form id="main-contact-form" class="contact-form" name="contact-form" method="post" action="sendemail.php">
                    <div class="col-sm-5 col-sm-offset-1">
                        <div class="form-group">
                            <label>Nombre *</label>
                            <input type="text" name="name" class="form-control" required="required">
                        </div>
                        <div class="form-group">
                            <label>Numero de documento *</label>
                            <input type="email" name="email" class="form-control" required="required">
                        </div>
                        <div class="form-group">
                            <label>Calificanos *</label>
                            <input type="number" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Reclamos *</label>
                            <input type="text" class="form-control">
                        </div>                        
                        <div class="form-group">
                            <button type="submit" name="submit" class="btn btn-primary btn-lg" required="required">ENVIAR</button>
                        </div>
                    </div>
                </form> 
            </div>
        </div>
    </section>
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
