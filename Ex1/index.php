<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro com JSON</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <?php

  $admin = [
    "admin",
    "admin@gmail.com",
  ];



  if($_SERVER['REQUEST_METHOD'] === $_POST)
    if(isset($_POST['nome']) && isset($_POST['email']) && !empty($_POST['nome']) && !empty($_POST['email'])){
      $email = htmlspecialchars($_POST['email']);
      $name = htmlspecialchars($_POST['nome']);
      if($nome === $admin[0] && $email === $admin[1]){

      }else{
        header("Location: index.php");
        exit();
      }


    }else{
      header("Location: index.php");
      exit();
    }

  
  
  
  
  
  
  ?>
  <div id="form">
  <h2>Cadastro de Usuários (JSON)</h2>
  
  <form action="salvar.php" method="post">
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>

    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br><br>

    <button type="submit">Cadastrar</button>
  </form>
</div>

</body>
</html>