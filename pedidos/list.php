<?php
include('../conexao.php');
include('../includes/header.php');

$sql = "SELECT p.*, u.nome AS usuario FROM pedidos p JOIN usuarios u ON p.id_usuario = u.id ORDER BY p.id DESC";
$res = $conn->query($sql);
?>
<div class="container">
  <h2>Pedidos <a class="card" href="create.php">+ Novo</a></h2>
  <table>
    <tr><th>ID</th><th>Produto</th><th>Valor</th><th>Usuário</th><th>Ações</th></tr>
    <?php while($p = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['produto']) ?></td>
        <td>R$ <?= number_format($p['valor'],2,',','.') ?></td>
        <td><?= htmlspecialchars($p['usuario']) ?></td>
        <td>
          <a href="edit.php?id=<?= $p['id'] ?>">Editar</a> |
          <a href="delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Excluir este pedido?')">Excluir</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include('../includes/footer.php'); ?>
