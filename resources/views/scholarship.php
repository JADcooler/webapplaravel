<?php echo "<h1 style='position:absolute;margin-top=0%;margin-left:50%;'>hello from scholarship</h1>";
$s=[12,3,4];
foreach($registernumbers as $key) {
  // code...
  echo "$key <br>";
}
$d=serialize($registernumbers);
echo $d;
$s=unserialize($d);
foreach($s as $key) {
  // code...
  echo "$key <br>";
}

?>