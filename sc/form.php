<?php
error_reporting(E_ALL);
ini_set('display_errors', 'on');

$arg = $_GET['arg'];
$arg2 = $_GET['arg2'];
$arg3 = $_GET['arg3'];

if((int)$arg == 0 or (int)$arg2 == 0) {
    echo 'String';
} else if ($arg3 == '+') {
    echo $arg.'+'.$arg2.'='.$arg+$arg2;
} else if ($arg3 == '-') {
    echo $arg.'-'.$arg2.'='.$arg-$arg2;
} else if ($arg3 == '*') {
    echo $arg.'*'.$arg2.'='.$arg*$arg2;
} else if ($arg3 == '/') {
    echo $arg.'/'.$arg2.'='.$arg/$arg2;
}
?><br>

<pre>
error_reporting(E_ALL);
ini_set('display_errors', 'on');

$arg = $_GET['arg'];
$arg2 = $_GET['arg2'];
$arg3 = $_GET['arg3'];

if((int)$arg == 0 or (int)$arg2 == 0) {
    echo 'String';
} else if ($arg3 == '+') {
    echo $arg.'+'.$arg2.'='.$arg+$arg2;
} else if ($arg3 == '-') {
    echo $arg.'-'.$arg2.'='.$arg-$arg2;
} else if ($arg3 == '*') {
    echo $arg.'*'.$arg2.'='.$arg*$arg2;
} else if ($arg3 == '/') {
    echo $arg.'/'.$arg2.'='.$arg/$arg2;
}
</pre>

<a href="/">Back</a>