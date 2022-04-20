<?php echo "<h1 style='text-align:center;'>hello from scholarship</h1>";
$s=[12,3,4];
foreach($s as $key) {
  // code...
  echo "$key <br>";
}
$d=serialize($s);
echo $d;
$s=unserialize($d);
foreach($s as $key) {
  // code...
  echo "$key <br>";
}

?>