<?php
session_start();
include "vue_generique.php";
include "site.php";
include "connexion.php";

$site = new Site();

$vueGenerique = new VueGenerique();

$site->exec();

$contenu = $vueGenerique->getAffichage(); 
echo $contenu;


?>
<script>

let isNavigatingAway = false;

window.addEventListener('click', () => {
  isNavigatingAway = true;
});

window.addEventListener('beforeunload', function () {
  if (!isNavigatingAway) {
    navigator.sendBeacon('index.php?module=csv&action=fileDeleteBySession');
  }
  <?php
    
  ?>
});

</script>