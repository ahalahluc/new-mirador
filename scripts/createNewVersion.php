<?php
$file = fopen(dirname(dirname(__FILE__))."/admin/conf/version.php", "w");
$randNumber = bin2hex(random_bytes(3));
$x = "<?php define('VERSION', '$randNumber'); ?>";
fwrite($file, $x);
fclose($file);
?>
