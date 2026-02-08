<?php include("includes/header.php") ?>
<?php include("includes/navegador.php") ?>


<div class="contenedor">
    <img src="imagenes/20.jpg" class="img-fluid img-thumbnail"/>
    <div class="texto-encima">Proyecto CRUD (Create, Read, Update, Delete)</div>
    <div class="centrado">SENA Comercio y Turismo Regional Quindio</div>
</div>

<style>
.contenedor{
    position: relative;
    display: inline-block;
    text-align: center;
}

.texto-encima{
    position: absolute;
    top: 10px;
    left: 25%;
    font-size: 3rem;
    font-family: 'Alfa', Arial;
    color: white;

}
.centrado{
    position: absolute;
    top: 97%;
    left: 50%;
    font-size: 2rem;
    font-family: 'Alfa', Arial;
    color: white;
    transform: translate(-50%, -50%);
}
</style>
<?php include("includes/footer.php")?>