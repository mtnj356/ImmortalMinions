<?php
include_once("inc/settings.php");
db_connect();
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
            //check for form
            if (isset($_POST['vis']) and $_POST['vis'] == 1) {
                //send mail
                $to = "webmaster@immortalminions.com";
                $subject = "Immortal Minions - Contact Form";
                // strip line breaks / validate so visitor input cannot inject mail headers
                $contact_name = str_replace(array("\r", "\n"), ' ', isset($_POST['name']) ? (string) $_POST['name'] : '');
                $contact_email = filter_var(trim(isset($_POST['email']) ? (string) $_POST['email'] : ''), FILTER_VALIDATE_EMAIL) ?: '';
                $message = "Message from:\n\n"
                        . "Name: " . $contact_name . "\n"
                        . "eMail: " . $contact_email . "\n"
                        . "---\n" . $_POST['body'] . "\n---\n";
                $headers = "From: webmaster@immortalminions.com\r\nReply-To: " . $contact_email . "\r\nX-Mailer: PHP/" . phpversion();
                //mail($to, $subject, $message, $headers);
                echo "<br><p style='color:green'>Your message was sent!</p><br>";
            }
            ?>

            <form action="contact.php" method="post">
                <input type="hidden" name="vis" value="1">
                <div class="form-group">
                    <label for="name">Your Name:</label>
                    <input class="form-control" id="name" type="text" name="name">
                </div>

                <div class="form-group">
                    <label for="email">Your Email:</label>
                    <input class="form-control" id="email" type="text" name="email">
                </div>

                <div class="form-group">
                    <label for="body">Message:</label>
                    <textarea class="form-control" id="body" cols="60" rows="5" name="body"></textarea>
                </div>
                <button type="submit" class="btn btn-success">Send</button>
            </form>

        </div>

        <footer>
            <?php include("footer.php"); ?>
        </footer>
    </body>
</html>
