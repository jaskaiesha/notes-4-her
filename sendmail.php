<?php
// sendmail.php receives the contact form, emails it, and
// shows the visitor a confirmation page.
// WEBDEV-114 Contact Form Sample, revised Fall 2026.
//
// The form sends its data here because its action attribute
// says action="sendmail.php".
// This file only runs on the web server. Opened on your own
// computer it shows as plain text or downloads. That is normal.


// Settings: the only PHP you need to change

// 1. Your own MATC email address, inside the quotes.
$admin_email = "thigpejk@gmatc.matc.edu";

// 2. The name of your site. It goes in the email subject line.
$site_name = "Notes 4 Her";

// End of settings.
// Everything below works for ANY form you build. It reads every
// field your form sends, by its name attribute, so you never have
// to add a line here when you add a field to your form.


// htmlspecialchars stops anything a visitor typed from being
// treated as HTML when we show it back to them on this page.
function show($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Header lines in an email end at a line break, so a line break
// typed into a form could sneak in extra headers. Remove them.
function one_line($text) {
    return trim(str_replace(array("\r", "\n", "<", ">"), " ", $text));
}

$fields = array();   // label => value, in the order of the form
$error  = "";        // stays empty unless something goes wrong
$name   = "";
$email  = "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Someone opened sendmail.php directly instead of using the form.
    $error = "This page shows the result of the contact form. Please fill out the form first.";
} else {

    // Collect every field the form sent. The name attribute becomes
    // the label, so name="best_time" shows up as "Best time".
    foreach ($_POST as $key => $value) {
        if (is_array($value)) {
            // Checkboxes named like interests[] arrive as a list.
            $value = implode(", ", $value);
        }
        $label = ucfirst(str_replace(array("_", "-"), " ", $key));
        $fields[$label] = trim($value);
    }

    // The two fields every contact form must have.
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    if (isset($_POST["name"])) {
        $name = $_POST["name"];
    } elseif (isset($_POST["first_name"]) || isset($_POST["last_name"])) {
        $first = isset($_POST["first_name"]) ? $_POST["first_name"] : "";
        $last  = isset($_POST["last_name"]) ? $_POST["last_name"] : "";
        $name  = $first . " " . $last;
    }
    $name = one_line($name);

    // Never trust the browser's validation alone. Check again here.
    if ($name === "") {
        $error = "Your form needs a field named name (or first_name and last_name), and it was empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "That email address does not look complete. Please go back and check it.";
    } else {

        // Subject line: uses a field named subject if the form has one.
        if (isset($_POST["subject"]) && trim($_POST["subject"]) !== "") {
            $subject = $site_name . ": " . one_line($_POST["subject"]);
        } else {
            $subject = $site_name . ": message from " . $name;
        }

        // The body of the email, one line per field.
        $body = "Sent from the contact form on " . $site_name . "\n\n";
        foreach ($fields as $label => $value) {
            $body .= $label . ": " . $value . "\n";
        }

        // From and CC: the visitor. CC is what sends them their copy.
        $headers  = "From: " . $name . " <" . $email . ">\r\n";
        $headers .= "CC: " . $name . " <" . $email . ">";

        // Actually send it. mail() answers true if the server accepted it.
        if (!mail($admin_email, $subject, $body, $headers)) {
            $error = "The server could not send your message. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Contact confirmation metadata -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description"
          content="Confirmation of a contact form message sent to Notes 4 Her.">

    <title>Message Confirmation | Notes 4 Her</title>
    <link rel="icon" href="images/favicon.ico">
    <link rel="stylesheet" href="styles/main.css">
</head>

<body>
    <header>
        <!-- Contact page banner -->
        <img src="images/ContactBanner.png"
             alt="Notes 4 Her contact banner">
    </header>
    <!-- Website navigation -->
    <nav class="navbar">
        <ul class="menu">
            <li><a href="index.html">Home</a></li>
            <li><a href="affirmations.html">Affirmations</a></li>
            <li><a href="journal.html">Journal</a></li>
            <li><a href="goals.html">Goals</a></li>
            <li><a href="resources.html">Resources</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="contact.html" class="current">Contact</a></li>
        </ul>
    </nav>

    <main>
        <section class="confirmation-page">

            <?php if ($error === "") { ?>
                <!-- Confirmation after successful submission -->
                <h1>Thank You for Reaching Out!</h1>

                <p>
                    Thank you, <?php echo show($name); ?>!
                </p>

                <p>
                    Your message has been sent to Notes 4 Her.
                    We appreciate you taking the time to connect!
                </p>

                <p>
                    A copy of your message was sent to
                    <?php echo show($email); ?>.
                </p>

                <h2>Your Submitted Information</h2>

                <dl class="confirmation">
                    <?php foreach ($fields as $label => $value) { ?>
                        <dt><?php echo show($label); ?></dt>
                        <dd>
                            <?php
                            echo $value === ""
                                ? "(left blank)"
                                : nl2br(show($value), false);
                            ?>
                        </dd>
                    <?php } ?>
                </dl>

            <?php } else { ?>
                <!-- Error message if submission fails -->
                <h1>Your Message Was Not Sent</h1>

                <p class="error">
                    <?php echo show($error); ?>
                </p>

            <?php } ?>
            <!-- Return visitors to the contact page -->
            <p>
                <a href="contact.html">Back to Contact</a>
            </p>

        </section>
    </main>

    <footer>
        <p>
            &copy; Notes 4 Her |
            Affirm &middot; Reflect &middot; Grow
        </p>
    </footer>
</body>
</html>
