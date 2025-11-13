<?php
include('../conexao.php');
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = $_POST['nome'];
  $email = $_POST['email'];
  $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

  $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $nome, $email, $senha);
  if ($stmt->execute()) $msg = "Usuário cadastrado com sucesso!";
  else $msg = "Erro: " . $stmt->error;
}
include('../includes/header.php');
?>
<div class="container">
  <h2>Novo Usuário</h2>
  <p><?= $msg ?></p>
  <form method="POST">
    <div class="form-row"><input name="nome" placeholder="Nome" required></div>
    <div class="form-row"><input name="email" type="email" placeholder="Email" required></div>
    <div class="form-row"><input name="senha" type="password" placeholder="Senha" required></div>
    <button class="btn-primary">Salvar</button>
  </form>
</div>
<?php include('../includes/footer.php'); ?>
