<?php
require_once __DIR__ . '/../secrets.php';

//PHP 8.1+ throws exceptions on mysqli errors by default; this codebase
//expects the old behavior (errors just return false).
mysqli_report(MYSQLI_REPORT_OFF);

$mysqli = mysqli_connect($database['host'], $database['user'], $database['password'], $database['name']);

function db_connect() {
    global $database;
    global $mysqli;
    mysqli_connect($database['host'], $database['user'], $database['password'])
            or die("<p>Can't connect to database: " . $mysqli->connect_error . "</p>");
    $mysqli->select_db($database['name'])
            or die("<p>Can't select database $database[name]: " . $mysqli->error . "</p>");
}

function select_row($query) {
    $result = safe_query($query);
    $row = $result->fetch_row();
    $result->free();
    return $row;
}

function select_array($query) {
    $result = safe_query($query);
    $ar = mysql_fetch_array($result, MYSQL_ASSOC);
    $result->free();
    return $ar;
}

function safe_query($query) {
    global $mysqli;
    $result = $mysqli->query($query);
    if (!$result) {
        error_log("MySQL query failed: " . $mysqli->error . " | " . $query);
        die("<p>Sorry, something went wrong.</p>");
    }
    return $result;
}

function check_login() {
    global $mysqli;
    //first check logged in session
    $u = isset($_SESSION['user']) ? $_SESSION['user'] : '';
    $l = isset($_SESSION['log']) ? $_SESSION['log'] : '';
    //escape strings
    $u = $mysqli->real_escape_string($u);
    $l = $mysqli->real_escape_string($l);

    //check logged
    $sql = "SELECT id FROM users WHERE username = '$u' AND logged = '$l'";
    list($id) = select_row($sql);
    if ($id > 0) {
        return $id;
    }

    //no luck so try password in post
    $u = isset($_POST['user']) ? $_POST['user'] : '';
    $p = isset($_POST['pass']) ? $_POST['pass'] : '';
    //escape strings
    $u = $mysqli->real_escape_string($u);
    $p = $mysqli->real_escape_string($p);

    $sql = "SELECT id,admin FROM users WHERE username = '$u' AND password = MD5('$p')";
    list($id,$admin) = select_row($sql);
    if ($id > 0) {
        //new login generate logged
        srand((double) microtime() * 1000000);
        $logged = rand(100000, 999999999);

        //update session
        $_SESSION['user'] = $_POST['user'];
        $_SESSION['log'] = $logged;
        $_SESSION['admin'] = $admin;

        //update database
        $sql = "UPDATE users SET logged=$logged WHERE id=$id";
        $res = safe_query($sql);

        return $id;
    }

    //no luck not logged in
    return 0;
}


function php2js($php = array(), $name = 'foo', $useVar = TRUE) {
    if (!is_array($php)) {
        trigger_error('The frist parameter has to be an array - ' . print_r($php, true), E_USER_ERROR);
        die();
    }

    global $first;
    if ($first) {
        if ($useVar) {
            echo 'var ';
        }
        echo $name . ' = ';
        $first = FALSE;
    }

    echo "new Object();\n";
    foreach ($php as $key => $value) {
        $OName = $name . '[';
        if (is_numeric($key)) {
            $OName .= $key;
        } else {
            $OName .= '"' . addslashes($key) . '"';
        }
        $OName .= ']';

        echo $OName . ' = ';

        if (is_array($value)) {
            php2js($value, $OName, FALSE);
        } else {
            if (is_numeric($value)) {
                echo $value;
            } else {
                echo '"' . addslashes($value) . '"';
            }
            echo ";\n";
        }
    }
}
?>