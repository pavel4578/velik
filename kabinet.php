<?php
include 'temp/bd.php';
if (!isset($_SESSION['id_user'])) {
    header("Location: avto.php");
    exit();
}

$id_user = $_SESSION['id_user'];

if (!empty($_POST)) {
    $fio = $_POST['fio'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];
    $mysqli->query("UPDATE user SET fio = '$fio', email = '$email', tel = '$tel' WHERE id_user = '$id_user'");
}

$res_u = $mysqli->query("SELECT * FROM user WHERE id_user = '$id_user'");
$user = $res_u->fetch_assoc();

include 'temp/head.php';
include 'temp/nav.php';
?>

<div class="container mt-4">
  <div class="row">
    <div class="col-md-5">
      <h4>Личные данные</h4>
      <form method="POST" class="needs-validation" novalidate>
        <div class="mb-3">
          <label class="form-label">ФИО</label>
          <input type="text" name="fio" class="form-control" value="<?php echo $user['fio']; ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Телефон</label>
          <input type="text" name="tel" class="form-control" value="<?php echo $user['tel']; ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
      </form>
    </div>

    <div class="col-md-7">
      <h4>Мои заказы</h4>
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Велосипед</th>
            <th>Дата</th>
            <th>Часы</th>
            <th>Итого</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql_z = "SELECT zakazy.*, velosipedy.nomer FROM zakazy JOIN velosipedy ON zakazy.id_velosiped = velosipedy.id_velosiped WHERE zakazy.id_user = '$id_user'";
          $res_z = $mysqli->query($sql_z);
          while ($z = $res_z->fetch_assoc()):
          ?>
          <tr>
            <td><?php echo $z['nomer']; ?></td>
            <td><?php echo $z['data_zakaza']; ?></td>
            <td><?php echo $z['kolichestvo_chasov']; ?></td>
            <td><?php echo $z['itogo_cena']; ?> руб.</td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'temp/footer.php'; ?>
