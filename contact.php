<?php
include_once("inc/settings.php");
db_connect();

//Contact form. Messages are saved to the contact_messages table and are read
//on admin_messages.php (administrators only). Nothing is emailed: this server
//has no outgoing mail set up, and webmaster@immortalminions.com has no mailbox.
$contact_status = '';   // '' (nothing yet), 'ok', or an error message to show
$contact_name = '';
$contact_email = '';
$contact_body = '';

if (isset($_POST['vis']) and $_POST['vis'] == 1) {
    $contact_name = trim(str_replace(array("\r", "\n"), ' ', (string) (isset($_POST['name']) ? $_POST['name'] : '')));
    $contact_email = trim((string) (isset($_POST['email']) ? $_POST['email'] : ''));
    $contact_body = trim((string) (isset($_POST['body']) ? $_POST['body'] : ''));
    $contact_ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';

    if (!empty($_POST['website'])) {
        //hidden honeypot field: only bots fill it in, so quietly pretend it worked
        $contact_status = 'ok';
        $contact_name = $contact_email = $contact_body = '';
    } elseif ($contact_body === '') {
        $contact_status = 'Please type a message.';
    } elseif (strlen($contact_body) > 5000 || strlen($contact_name) > 100 || strlen($contact_email) > 255) {
        $contact_status = 'Sorry, that message is too long.';
    } elseif ($contact_email !== '' && !filter_var($contact_email, FILTER_VALIDATE_EMAIL)) {
        $contact_status = 'That email address does not look right. Please check it, or leave it blank.';
    } else {
        $mysqli->set_charset('utf8mb4');
        $recent = 0;
        $stmt = $mysqli->prepare("SELECT COUNT(*) FROM contact_messages WHERE ip = ? AND created > NOW() - INTERVAL 1 HOUR");
        if ($stmt) {
            $stmt->bind_param("s", $contact_ip);
            $stmt->execute();
            $stmt->bind_result($recent);
            $stmt->fetch();
            $stmt->close();
        }
        if ($recent >= 5) {
            $contact_status = 'Too many messages from your connection. Please try again later.';
        } else {
            $stmt = $mysqli->prepare("INSERT INTO contact_messages (created, name, email, body, ip) VALUES (NOW(), ?, ?, ?, ?)");
            $saved = false;
            if ($stmt) {
                $stmt->bind_param("ssss", $contact_name, $contact_email, $contact_body, $contact_ip);
                $saved = $stmt->execute();
                $stmt->close();
            }
            if ($saved) {
                $contact_status = 'ok';
                $contact_name = $contact_email = $contact_body = '';
            } else {
                error_log("contact form: could not save message: " . $mysqli->error);
                $contact_status = 'Sorry, we could not save your message right now. Please try again later.';
            }
        }
    }
}
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Contact Us</title>
        <?php include("common_head.php"); ?>
    </head>

    <body>

        <?php include("header.php"); ?>

        <div class="container">

            <h1>Contact Us</h1>

            <?php
            if ($contact_status === 'ok') {
                echo "<br><p style='color:green'>Thanks! Your message has been received.</p><br>";
            } elseif ($contact_status !== '') {
                echo "<br><p style='color:#d9534f'>" . htmlspecialchars($contact_status, ENT_QUOTES) . "</p><br>";
            }
            ?>

            <form action="contact.php" method="post">
                <input type="hidden" name="vis" value="1">
                <div class="form-group">
                    <label for="name">Your Name:</label>
                    <input class="form-control" id="name" type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($contact_name, ENT_QUOTES); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Your Email (optional, if you want a reply):</label>
                    <input class="form-control" id="email" type="text" name="email" maxlength="255" value="<?php echo htmlspecialchars($contact_email, ENT_QUOTES); ?>">
                </div>

                <div class="form-group">
                    <label for="body">Message:</label>
                    <textarea class="form-control" id="body" cols="60" rows="5" name="body" maxlength="5000"><?php echo htmlspecialchars($contact_body, ENT_QUOTES); ?></textarea>
                </div>

                <div style="position:absolute;left:-9999px;" aria-hidden="true">
                    <label for="website">Leave this field empty:</label>
                    <input id="website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
                </div>

                <button type="submit" class="btn btn-success">Send</button>
            </form>

        </div>

        <footer>
            <?php include("footer.php"); ?>
        </footer>
    </body>
</html>
