<?php
include('../conexao.php');
$msg = '';
$usuarios = $conn->query("SELECT * FROM usuarios ORDER BY nome");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario_id = $_POST['usuario_id'];
  $produto = $_POST['produto'];
  $valor = $_POST['valor'];
  $stmt = $conn->prepare("INSERT INTO pedidos (id_usuario, produto, valor) VALUES (?, ?, ?)");
  $stmt->bind_param("isd", $usuario_id, $produto, $valor);
  if ($stmt->execute()) $msg = "Pedido cadastrado!";
  else $msg = "Erro: " . $stmt->error;
}
include('../includes/header.php');
?>
<div class="container">
  <h2>Novo Pedido</h2>
  <p><?= $msg ?></p>
  <form method="POST">
    <div class="form-row">
      <label>Usuário</label>
      <select name="usuario_id" required>
        <option value="">Selecione...</option>
        <?php while($u = $usuarios->fetch_assoc()): ?>
          <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nome']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="form-row"><input name="produto" placeholder="Produto" required></div>
    <div class="form-row"><input name="valor" placeholder="Valor (ex: 199.90)" required></div>
    <button class="btn-primary">Salvar</button>
  </form>
</div>
<?php include('../includes/footer.php'); ?>
