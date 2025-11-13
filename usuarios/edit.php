<?php
include('../conexao.php');
$id = $_GET['id'] ?? 0;
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = $_POST['nome'];
  $email = $_POST['email'];
  $stmt = $conn->prepare("UPDATE usuarios SET nome=?, email=? WHERE id=?");
  $stmt->bind_param("ssi", $nome, $email, $id);
  if ($stmt->execute()) $msg = "Atualizado!";
  else $msg = "Erro: " . $stmt->error;
}

$dados = $conn->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();
include('../includes/header.php');
?>
<div class="container">
  <h2>Editar Usuário</h2>
  <p><?= $msg ?></p>
  <form method="POST">
    <div class="form-row"><input name="nome" value="<?= $dados['nome'] ?>" required></div>
    <div class="form-row"><input name="email" value="<?= $dados['email'] ?>" required></div>
    <button class="btn-primary">Salvar</button>
  </form>
</div>
<?php include('../includes/footer.php'); ?>
