<?php
include('../conexao.php');
$id = $_GET['id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario_id = $_POST['usuario_id'];
  $produto = $_POST['produto'];
  $valor = $_POST['valor'];
  $stmt = $conn->prepare("UPDATE pedidos SET usuario_id=?, produto=?, valor=? WHERE id=?");
  $stmt->bind_param("isdi", $usuario_id, $produto, $valor, $id);
  if ($stmt->execute()) $msg = "Atualizado!";
  else $msg = "Erro: " . $stmt->error;
}

$pedido = $conn->query("SELECT * FROM pedidos WHERE id=$id")->fetch_assoc();
$usuarios = $conn->query("SELECT * FROM usuarios ORDER BY nome");
include('../includes/header.php');
?>
<div class="container">
  <h2>Editar Pedido</h2>
  <p><?= $msg ?></p>
  <form method="POST">
    <div class="form-row">
      <label>Usuário</label>
      <select name="usuario_id" required>
        <?php while($u = $usuarios->fetch_assoc()): ?>
          <option value="<?= $u['id'] ?>" <?= $u['id']==$pedido['usuario_id']?'selected':'' ?>><?= htmlspecialchars($u['nome']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="form-row"><input name="produto" value="<?= $pedido['produto'] ?>" required></div>
    <div class="form-row"><input name="valor" value="<?= $pedido['valor'] ?>" required></div>
    <button class="btn-primary">Salvar</button>
  </form>
</div>
<?php include('../includes/footer.php'); ?>
