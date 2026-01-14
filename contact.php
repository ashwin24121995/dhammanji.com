<?php
$page_title = "Contact Us";
$success_message = '';
$error_message = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    // Check for spam (simple honeypot)
    if (isset($_POST['website']) && !empty($_POST['website'])) {
        $errors[] = 'Spam detected';
    }
    
    if (empty($errors)) {
        // Prepare email
        $to_emails = ['support@dhammanji.com', 'info@dhammanji.com'];
        $email_subject = 'Contact Form: ' . $subject;
        
        $email_body = "New contact form submission from Dhammanji website:\n\n";
        $email_body .= "Name: " . $name . "\n";
        $email_body .= "Email: " . $email . "\n";
        $email_body .= "Subject: " . $subject . "\n\n";
        $email_body .= "Message:\n" . $message . "\n\n";
        $email_body .= "---\n";
        $email_body .= "Submitted on: " . date('Y-m-d H:i:s') . "\n";
        $email_body .= "IP Address: " . $_SERVER['REMOTE_ADDR'] . "\n";
        
        $headers = "From: noreply@dhammanji.com\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        // Send email to both addresses
        $mail_sent = true;
        foreach ($to_emails as $to_email) {
            if (!mail($to_email, $email_subject, $email_body, $headers)) {
                $mail_sent = false;
            }
        }
        
        if ($mail_sent) {
            $success_message = 'Thank you for contacting us! We will get back to you soon.';
            // Clear form data
            $name = $email = $subject = $message = '';
        } else {
            $error_message = 'Sorry, there was an error sending your message. Please try again later or email us directly at support@dhammanji.com';
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<section class="contact-section">
    <div class="container">
        <h1 class="section-title">Contact Us</h1>
        <p style="text-align: center; max-width: 600px; margin: 0 auto 3rem; color: var(--text-light);">
            Have questions or feedback? We'd love to hear from you! Fill out the form below and we'll get back to you as soon as possible.
        </p>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="contact-form" id="contactForm">
            <!-- Honeypot field for spam protection -->
            <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">
            
            <div class="form-group">
                <label for="name">Your Name *</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Your Email *</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="subject">Subject *</label>
                <input 
                    type="text" 
                    id="subject" 
                    name="subject" 
                    value="<?php echo isset($subject) ? htmlspecialchars($subject) : ''; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="message">Your Message *</label>
                <textarea 
                    id="message" 
                    name="message" 
                    required
                ><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
            </div>

            <button type="submit" class="btn">Send Message</button>
        </form>

        <div style="margin-top: 4rem; text-align: center;">
            <h2 style="color: var(--primary-color); margin-bottom: 2rem;">Other Ways to Reach Us</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; text-align: left;">
                <div style="background: var(--light-green); padding: 2rem; border-radius: 10px;">
                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">📧 Email</h3>
                    <p>
                        <a href="mailto:support@dhammanji.com">support@dhammanji.com</a><br>
                        <a href="mailto:info@dhammanji.com">info@dhammanji.com</a>
                    </p>
                </div>
                <div style="background: var(--light-green); padding: 2rem; border-radius: 10px;">
                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">🌐 Website</h3>
                    <p>
                        <a href="https://dhammanji.com" target="_blank">dhammanji.com</a>
                    </p>
                </div>
            </div>
        </div>

        <div style="margin-top: 3rem; text-align: center;">
            <h2 style="color: var(--primary-color); margin-bottom: 2rem;">Our Offices</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; text-align: left;">
                <div style="background: var(--white); padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">Registered Office</h3>
                    <p>
                        TANGAR, CHANHO, RANCHI,<br>
                        Tangar, Mandar,<br>
                        Ranchi-835214,<br>
                        Jharkhand, India
                    </p>
                </div>
                <div style="background: var(--white); padding: 2rem; border-radius: 10px; box-shadow: var(--shadow);">
                    <h3 style="color: var(--primary-color); margin-bottom: 1rem;">Regional Office</h3>
                    <p>
                        18th Cross Rd, 5 Block,<br>
                        Vidyaranyapura,<br>
                        Bengaluru, Karnataka 560097,<br>
                        India
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
