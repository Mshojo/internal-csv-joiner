<?php
session_start();
include "vue_generique.php";
include "site.php";
include "connexion.php";

$site = new Site();

$vueGenerique = new VueGenerique();

$site->exec();

$contenu = $vueGenerique->getAffichage(); // Tampon vidé, contenu récupéré dans la variable
echo $contenu;

session_destroy();

?>
<script>

//efface les fichier dans le serveur, apres une fermeture de l'onglet
let isNavigatingAway = false;

window.addEventListener('click', () => {
  isNavigatingAway = true;
});

window.addEventListener('beforeunload', function () {
  // Si l'utilisateur n'a pas cliqué sur un lien ou bouton, on suppose une fermeture
  if (!isNavigatingAway) {
    navigator.sendBeacon('index.php?module=csv&action=fileDeleteBySession');
  }
  <?php
    
  ?>
});

</script>