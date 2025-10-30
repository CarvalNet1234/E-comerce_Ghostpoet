<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GhostPoet</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
        <link href="style.css" rel="stylesheet">
    
           
    <!-- Font Awesome -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

</head>

<style>
    *{
        padding: 0px;
        margin:0px;
    }

    body{
        background-image:url('assets/images/ver.png');
       background-size: cover;
        background-repeat:no-repeat;
    }
</style>
<body>












<div class="container text-center">
  <div class="row">
    <div class="col-lg-4 mt-4">
      <?php
       require_once 'classes/crud_livros.php';

?>
<h4 style="background-color:white;"><a href="index.php" style="color:red;text-decoration:none;"><?php  if(isset($_GET['lang']) && ($_GET['lang']=='en')){ echo "Back";}elseif(isset($_GET['lang']) && ($_GET['lang']=='pt')){ echo "Voltar";}else{ echo "Back";}?></a></h4>
 <?php
 
 $id=0;
 if(isset($_GET['id']))
 {
    $id = $_GET['id'];
 } 

$dados = crud_livros::exibir_livros_id($id);
foreach($dados as $date)
{?>
 
      <img src="<?php  echo $date['caminho'];?>" height="345px" width="100%" class="img-fluid rounded-start" alt="...">
      <h4 style="color:white;"><?php  echo $date['titulo'];?></h4>
      
   <p style="color:white;">_______________________________________________</p>
   <button class="btn btn-primary"><?php if(isset($_GET['lang']) && ($_GET['lang']=='en')){ echo "Download The Book";}elseif(isset($_GET['lang']) && ($_GET['lang']=='pt')){echo "Baixar o Livro";}else{ echo "Download The Book";}?></button>
       <p style="color:white;">_______________________________________________</p><br>

  

<?php
}
?>
    </div>
      
    <div class="col-lg-8 mt-4" style="color:white;">
      <cite  style="color:white; font-size:12pt;">  <?php  echo  $date['texto'];?></cite> 
    </div>
     
     
  <br>
</div>
 
  <script src="bootstrap/bootstrap.min.css"></script>
</body>
</html>