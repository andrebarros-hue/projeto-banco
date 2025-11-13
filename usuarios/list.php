<?php
include('../conexao.php');
include('../includes/header.php');

$res = $conn->query('SELECT * FROM usuarios ORDER BY id DESC');
?>
<div class="container">
  <h2>Usuários <a class="card" href="create.php">+ Novo</a></h2>
  <table>
    <tr><th>ID</th><th>Nome</th><th>Email</th><th>Criado</th><th>Ações</th></tr>
    <?php while($u = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['nome']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= $u['criado_em'] ?></td>
        <td>
          <a href="edit.php?id=<?= $u['id'] ?>">Editar</a> |
          <a href="delete.php?id=<?= $u['id'] ?>" onclick="return confirm('Excluir este usuário?')">Excluir</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include('../includes/footer.php'); ?>
