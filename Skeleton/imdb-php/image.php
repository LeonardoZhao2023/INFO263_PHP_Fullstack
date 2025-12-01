<!--This is not being used anymore as we are using external APIs-->

<!DOCTYPE html>
<html lang ="en">

<head>
    <meta   charset="UTF-8">
    <title>Title</title>
</head>
<body>

<?php
echo "The Godfather Cover Image<br />";
$url = "https://www.imdb.com/title/tt0068646";
$data = file_get_contents($url);
$start_pos = strpos($data, "https://m.media-amazon.com/images/M");
$end_pos = strpos($data, "\"", $start_pos);
$image_url = substr($data, $start_pos, $end_pos - $start_pos);
echo "<img src='$image_url' width='200' />";
?>

</body>

</html>

