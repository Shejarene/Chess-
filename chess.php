<!DOCTYPE html>
<html>
<head>
    <title>Chess Board</title>
    <style>
      
        td {
            width: 50px;
            height: 50px;
        }
        .black {
            background-color: black;
        }
        .white {
            background-color: white;
        }
    </style>
</head>
<body>

<h2>Chess Board</h2>
<table border="1" cellspacing="1" cellpadding="1">
<?php
for($row = 1; $row <= 4; $row++) {
   echo "<tr>";
    for($col = 1; $col <= 4; $col++) {
        // Determine color
        if(($row + $col) % 2 == 0) {
            echo "<td class='white'></td>";
        } else {
            echo "<td class='black'></td>";
        }
    }
    echo "</tr>";
}
?>
</table>

</body>
</html>
