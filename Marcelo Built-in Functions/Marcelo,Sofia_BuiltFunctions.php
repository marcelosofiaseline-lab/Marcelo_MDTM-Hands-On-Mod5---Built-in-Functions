<?php

include 'includes/header.php';
$chara = "I take full responsibility.";
$name = "Huening Kai♡";
$string = "♡Neteyam Sully♡";
$extra = "Neteyam te Suli Tsyeykitan";


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Built-in Functions</title>
</head>
<body>
    <h2>A. CHARACTER:</h2>
    <p><?= $chara?></p>
    <h2>B. NAME:</h2>
    <p><?= $name?></p>
    <h2>C. STRING:</h2>
    <p><?= $string?></p>
    <h2>C. EXTRA:</h2>
    <p><?= $extra?></p>

    <!-- Changing the Case of Characters -->
    <h3>Changing the Case of Characters </h3>
    <table>
        <tr>
            <th>
                Functions
            </th>
            <th>
                Output
            </th>
        </tr>
        <tr>
            <td>
                Lowercase:
            </td>
            <td>
                <?= strtolower($chara)?>
            </td>
        </tr>
        <tr>
            <td>
                Uppercase:
            </td>
            <td>
                <?= strtoupper($chara)?>
            </td>
        </tr>
        <tr>
            <td>
                Capitalize:
            </td>
            <td>
                <?= ucwords($chara)?>
            </td>
        </tr>
    </table>

    <!-- Counting Characters and Words -->
    <h3>Counting Characters and Words</h3>
    <table>
        <tr>
            <th>
                Functions
            </th>
            <th>
                Output
            </th>
        </tr>
        <tr>
            <td>
                Number of Characters:
            </td>
            <td>
                <?= strlen($name)?>
            </td>
        </tr>
        <tr>
            <td>
                Number of Words:
            </td>
            <td>
                <?= str_word_count($name)?>
            </td>
        </tr>
    </table>

    <!-- Removing and Replacing Characters -->
    <h3>Removing and Replacing Characters</h3>
    <table>
        <tr>
            <th>
                Functions
            </th>
            <th>
                Output
            </th>
        </tr>
        <tr>
            <td>
                Remove whitespaces from left:
            </td>
            <td>
                <?= ltrim($string, '♡')?>
            </td>
        </tr>
        <tr>
            <td>
                Remove whitespaces from right:
            </td>
            <td>
                <?= rtrim($string, '♡')?>
            </td>
        </tr>
        <tr>
            <td>
                Remove whitespace from left and right:
            </td>
            <td>
                <?= trim($string, '♡')?>
            </td>
        </tr>
        <tr>
            <td>
                String replace:
            </td>
            <td>
                <?= str_replace('♡', '!', $string)?>
            </td>
        </tr>
        <tr>
            <td>
                String ireplace:
            </td>
            <td>
                <?= str_ireplace('Sully', 'te Suli Tsyeykitan', $string)?>
            </td>
        </tr>
        <tr>
            <td>
                String Repeat:
            </td>
            <td>
                <?= str_repeat($string, 3)?>
            </td>
        </tr>
    </table>

    <!-- Other Built-in Functions -->
     <h3>Other Built-in Functions</h3>
     <table>
        <tr>
            <th>
                Functions
            </th>
            <th>
                Output
            </th>
        </tr>
        <tr>
            <td>
                strpos:
            </td>
            <td>
                <?= strpos($extra, 'te')?>
            </td>
        </tr>
        <tr>
            <td>
                stripos:
            </td>
            <td>
                <?= stripos($extra, 'Sul', 3)?>
            </td>
        </tr>
        <tr>
            <td>
                strrpos:
            </td>
            <td>
                <?= strrpos($extra, 'yam')?>
            </td>
        </tr>
        <tr>
            <td>
                strripos:
            </td>
            <td>
                <?= strripos($extra, 'Ne')?>
            </td>
        </tr>
        <tr>
            <td>
                strstr:
            </td>
            <td>
                <?= strstr($extra, 'te')?>
            </td>
        </tr>
        <tr>
            <td>
                stristr:
            </td>
            <td>
                <?= stristr($extra, 'Suli')?>
            </td>
        </tr>
        <tr>
            <td>
                stristr:
            </td>
            <td>
                <?= substr($extra, 2, 5)?>
            </td>
        </tr>
        <tr>
            <td>
                mb_strtoupper:
            </td>
            <td>
                <?= mb_strtoupper($extra)?>
            </td>
        </tr>
        <tr>
            <td>
                mb_strtolower:
            </td>
            <td>
                <?= mb_strtolower($extra)?>
            </td>
        </tr>
     </table>
</body>
<?php
include 'includes/footer.php';
?>
</html>