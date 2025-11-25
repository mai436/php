<?php
// 略
$city = htmlspecialchars($_GET['city'], ENT_QUOTES);
?>
// 略
$comparison = searchCityTime($city);
?>

<img class="result-card__img"
src="img/<?php echo $tokyo['img']?>"
alt="国旗">

<p class="result-card__city"><?php echo $tokyo['name'
]?></p>
<p class="result-card__time"><?php echo $tokyo['time'
]?></p>

<div class="result-card">
  <div class="result-card__img-wrapper">
    <img class="result-card__img" src="img/<?php echo $comparison['img']?>" alt="国旗">
  </div>
  <div class="result-card__body">
    <p class="result-card__city">
      <?php echo $comparison['name'
]?>
    </p>
    <p class="result-card__time">
      <?php echo $comparison['time'
]?>
    </p>
  </div>
</div>

$comparison = searchCityTime($city);






