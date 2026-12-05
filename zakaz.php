<?php
include 'temp/bd.php';
if (!isset($_SESSION['id_user'])) {
    header("Location: avto.php");
    exit();
}

if (!empty($_POST)) {
    $id_user = $_SESSION['id_user'];
    $id_velosiped = $_POST['id_velosiped'];
    $kolichestvo_chasov = $_POST['kolichestvo_chasov'];
    $data_zakaza = date("Y-m-d");

    $res_v = $mysqli->query("SELECT cena_chas FROM velosipedy WHERE id_velosiped = '$id_velosiped'");
    $vel = $res_v->fetch_assoc();
    $itogo_cena = $vel['cena_chas'] * $kolichestvo_chasov;

    $mysqli->query("INSERT INTO zakazy (id_user, id_velosiped, data_zakaza, kolichestvo_chasov, itogo_cena) VALUES ('$id_user', '$id_velosiped', '$data_zakaza', '$kolichestvo_chasov', '$itogo_cena')");
    header("Location: kabinet.php");
    exit();
}

include 'temp/head.php';
include 'temp/nav.php';
$selected_id = isset($_GET['id']) ? $_GET['id'] : 0;
?>

<div class="container mt-5" style="max-width: 500px;">
  <h3 class="mb-3">Оформление аренды</h3>
  <form method="POST" class="needs-validation" novalidate>
    <div class="mb-3">
      <label class="form-label">Выберите велосипед</label>
      <select name="id_velosiped" class="form-select" required>
        <?php
        $res = $mysqli->query("SELECT * FROM velosipedy");
        while ($row = $res->fetch_assoc()):
        ?>
          <option value="<?php echo $row['id_velosiped']; ?>" <?php if ($row['id_velosiped'] == $selected_id) echo 'selected'; ?>>
            <?php echo $row['nomer']; ?> (<?php echo $row['cena_chas']; ?> руб./час)
          </option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Количество часов</label>
      <input type="number" name="kolichestvo_chasov" class="form-control" min="1" max="24" placeholder="Например: 2" required>
      <div class="invalid-feedback">Укажите количество часов (от 1 до 24)</div>
    </div>
    <button type="submit" class="btn btn-success w-100">Заказать</button>
  </form>
</div>

<?php include 'temp/footer.php'; ?>
