<?php session_start(); ?>
<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Contact Messages</title>
        <?php
        include('common_head.php');
        ?>
    </head>
    <body>
        <?php
        include('header.php');
        $id = check_login();
        ?>
        <div class="container">
            <?php
            if ($id == 0 || $_SESSION['admin'] != 1) {
                ?>
                <br>You Must Log-In to view this Page:<br>
                <?php
            } else {
                ?>
                <h2>Contact Messages</h2>
                <p><a href="admin_index.php">Back to the Administrator Control Panel</a></p>
                <?php
                $mysqli->set_charset('utf8mb4');
                $result = $mysqli->query("SELECT created, name, email, body, ip FROM contact_messages ORDER BY id DESC LIMIT 200");
                if (!$result || $result->num_rows == 0) {
                    echo "<p>No messages yet.</p>";
                } else {
                    echo "<p>Newest first (up to 200). Times are server time (UTC).</p>";
                    while ($row = $result->fetch_assoc()) {
                        echo "<div style='border:1px solid #555;border-radius:6px;padding:10px 14px;margin-bottom:12px;'>";
                        echo "<strong>" . htmlspecialchars($row['created'], ENT_QUOTES) . "</strong> &mdash; ";
                        echo htmlspecialchars($row['name'] !== '' ? $row['name'] : '(no name)', ENT_QUOTES);
                        if ($row['email'] !== '') {
                            echo " &lt;" . htmlspecialchars($row['email'], ENT_QUOTES) . "&gt;";
                        }
                        echo " <span style='opacity:.6'>[" . htmlspecialchars($row['ip'], ENT_QUOTES) . "]</span>";
                        echo "<div style='white-space:pre-wrap;margin-top:6px;'>" . htmlspecialchars($row['body'], ENT_QUOTES) . "</div>";
                        echo "</div>";
                    }
                    $result->free();
                }
            }
            ?>
        </div>

        <?php
        include('footer.php');
        ?>
    </body>
</html>
