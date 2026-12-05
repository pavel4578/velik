<?php
include 'temp/bd.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Менеджер') {
    header("Location: avto.php");
    exit();
}

if (isset($_GET['del'])) {
    $id_del = $_GET['del'];
    $mysqli->query("DELETE FROM velosipedy WHERE id_velosiped = '$id_del'");
    header("Location: menedzher.php");
    exit();
}

if (isset($_POST['add'])) {
    $nomer = $_POST['nomer'];
    $cena_chas = $_POST['cena_chas'];
    $foto = "img/" . basename($_FILES['foto']['name']);
    move_uploaded_file($_FILES['foto']['tmp_name'], $foto);

    $mysqli->query("INSERT INTO velosipedy (nomer, foto, cena_chas) VALUES ('$nomer', '$foto', '$cena_chas')");
    header("Location: menedzher.php");
    exit();
}

if (isset($_POST['edit'])) {
    $id_velosiped = $_POST['id_velosiped'];
    $nomer = $_POST['nomer'];
    $cena_chas = $_POST['cena_chas'];
    $mysqli->query("UPDATE velosipedy SET nomer = '$nomer', cena_chas = '$cena_chas' WHERE id_velosiped = '$id_velosiped'");
    header("Location: menedzher.php");
    exit();
}

include 'temp/head.php';
include 'temp/nav.php';
?>

<div class="container mt-4">
  <h3>Управление велосипедами</h3>

  <form method="POST" enctype="multipart/form-data" class="row g-3 mb-4 mt-2">
    <div class="col-md-3">
      <input type="text" name="nomer" class="form-control" placeholder="Номер (VEL-004)" required>
    </div>
    <div class="col-md-3">
      <input type="number" name="cena_chas" class="form-control" placeholder="Цена за час" required>
    </div>
    <div class="col-md-4">
      <input type="file" name="foto" class="form-control" required>
    </div>
    <div class="col-md-2">
      <button type="submit" name="add" class="btn btn-success w-100">Добавить</button>
    </div>
  </form>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Фото</th>
        <th>Номер</th>
        <th>Цена за час</th>
        <th>Действия</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = $mysqli->query("SELECT * FROM velosipedy");
      while ($row = $res->fetch_assoc()):
      ?>
      <tr>
        <form method="POST">
          <td><?php echo $row['id_velosiped']; ?><input type="hidden" name="id_velosiped" value="<?php echo $row['id_velosiped']; ?>"></td>
          <td><img src="<?php echo $row['foto']; ?>" width="60"></td>
          <td><input type="text" name="nomer" class="form-control" value="<?php echo $row['nomer']; ?>"></td>
          <td><input type="number" name="cena_chas" class="form-control" value="<?php echo $row['cena_chas']; ?>"></td>
          <td>
            <button type="submit" name="edit" class="btn btn-warning btn-sm">Сохранить</button>
            <a href="menedzher.php?del=<?php echo $row['id_velosiped']; ?>" class="btn btn-danger btn-sm">Удалить</a>
          </td>
        </form>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'temp/footer.php'; ?>
