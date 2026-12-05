<?php
include 'temp/bd.php';
include 'temp/head.php';
include 'temp/nav.php';
session_start();
if(!empty($_SESSION['role'])){
    $role=($_SESSION['role']);
    if($role=='Клиент'){
        include 'temp/nav_client.php';
    }
    if($role=='Менеджер'){
        include 'temp/nav_manager.php';
    }
}else{
    include 'temp/nav.php';
}
?>


<div class="container mt-4">
  <h2 class="mb-4">Наши велосипеды</h2>
  <div class="row">
    <?php
    $res = $mysqli->query("SELECT * FROM velosipedy");
    while ($row = $res->fetch_assoc()):
    ?>
    <div class="col-md-4 mb-4">
      <div class="card">
        <img src="<?php echo $row['foto']; ?>" class="card-img-top" style="height: 220px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title">Номер: <?php echo $row['nomer']; ?></h5>
          <p class="card-text">Цена за час: <b><?php echo $row['cena_chas']; ?> руб.</b></p>
          <?php if (isset($_SESSION['id_user']) && $_SESSION['role'] == 'klient'): ?>
            <a href="zakaz.php?id=<?php echo $row['id_velosiped']; ?>" class="btn btn-primary">Арендовать</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>


