<!DOCTYPE html>
<html>
<head>
    <title>Chess Board</title>
</head>
<body>
    <table width="270px" cellspacing="0" cellpadding="0" border="1">
        <?php
        for ($row = 0; $row < 8; $row++) {
            echo "<tr>";
            for ($col = 0; $col < 8; $col++) {
                
                $color = (($row + $col) % 2 == 0) ? "#FFFFFF" : "#000000";
                echo "<td bgcolor=\"$color\" height=\"30px\" width=\"30px\"></td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
