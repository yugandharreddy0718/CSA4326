<?php
$a=simplexml_load_file("students.xml");
foreach($a->student as $b)
{
echo "regno:".$b->regno."<br>";
echo "name:" .$b->name ."<br>";
echo "dept:" .$b->dept ."<br>";
}
?>