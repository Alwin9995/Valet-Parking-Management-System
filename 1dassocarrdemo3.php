<?php

session_start();
print "<form method='POST' action=''>";
print "Enter the limit: ";
print "<input type=text name='t1'>";
print "<input type='submit' name='s1' value=Submit>";
print "</form>";

if(isset($_POST['s1']))
{
 $n=$_POST['t1'];
 $_SESSION['n']= $n;
 print "<form method='POST' action=''>";
 print "Enter the keys<br> ";
 for($i=0;$i<$n;$i++)
{
 print "<input type=text name='txtk$i' size=5>";
 }
 print "<br>Enter the values<br> ";
 for($i=0;$i<$n;$i++)
{
 print "<input type=text name='txtv$i' size=5>";
 }
 print "<input type=submit name='s2'  value=Submit>";
 }

$arrk=array();
$arrv=array();

if(isset($_POST['s2']))
{
 $n=$_SESSION['n'];
 session_destroy();
 for($i=0;$i<$n;$i++)
{
 $arrk[$i]=$_POST['txtk'.$i];
 $arrv[$i]=$_POST['txtv'.$i];
 }

$arr=array();

for($i=0;$i<$n;$i++)
{
 $arr[$arrk[$i]]=$arrv[$i];
 }

$s=sizeof($arr);
$i=0;
foreach($arr as $key=>$value)
{
 echo $key."=>".$value;
 $i++;
 if($i!=sizeof($arr))
 echo ",";
}
}
 
?>