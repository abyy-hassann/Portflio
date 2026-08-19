<?php
// --- CONFIGURATION ---
$host = "sql123.infinityfree.com";
$db   = "portfolio_db";
$user = "if0_41828406";
$pass = "";
$my_email = "ah8787840@gmail.com"; // <-- Yahan apna asli email likhein

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name    = $_POST['name'];
        $email   = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];

        // 1. DATABASE MEIN SAVE KARNA
        $sql = "INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $subject, $message]);

        // 2. EMAIL BHEJNA (Live server par kaam karega)
        $to = $my_email;
        $email_subject = "New Portfolio Message: " . $subject;
        $email_body = "Aapko ek naya message mila hai.\n\n".
                      "Naam: $name\n".
                      "Email: $email\n".
                      "Message: \n$message";
        
        $headers = "From: webmaster@yourdomain.com";

        // @ lagaya hai taake localhost par error na aaye
        @mail($to, $email_subject, $email_body, $headers);
        
        $status = "success";
    }
} catch (PDOException $e) {
    $error_msg = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | AbdulHassan</title>
    
   <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="-192x192" href="web-app-manifest-192x192.png">
    <link rel="icon" type="image/png" sizes="-512x512" href="web-app-manifest-512x512.png">
    <link rel="manifest" href="site.webmanifest"> 


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body { background-color: #ffffff; color: #333; font-family: 'Inter', sans-serif; }
        .container { max-width: 600px; padding-top: 80px; padding-bottom: 50px; }
        
        /* Back Button Style */
        .back-link {
            text-decoration: none;
            color: #999;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            margin-bottom: 30px;
        }
        .back-link:hover {
            color: #f9861a;
            transform: translateX(-5px);
        }

        /* Minimal Inputs */
        .form-control {
            border: none;
            border-bottom: 2px solid #eee;
            border-radius: 0;
            padding: 15px 0;
            margin-bottom: 25px;
            transition: border-color 0.3s;
            background: transparent;
        }
        .form-control:focus {
            box-shadow: none;
            border-bottom-color: #000;
            background: transparent;
        }

        /* Submit Button */
        .btn-black {
            background: #000;
            color:  #999;
            border-radius: 4px;
            padding: 12px 50px;
            font-weight: 600;
            border: 1px solid #000;
            transition: all 0.3s;
            width: 100%;
        }
        .btn-black:hover {
            background: #f9861a;
            color: #000;
        }

        h1 { font-weight: 800; letter-spacing: -2px; margin-bottom: 40px; font-size: 3rem; }
        
        .alert { border-radius: 0; border: none; background-color: #f9861a; color: #000; border-left: 4px solid #f9861a; }
    </style>
</head>
<body>
    <div class="mt-4"> 
    <div id="loader" class="dots-fade">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>

<div class="container">
    
    <a href="index.html" class="back-link">
        <i class="fas fa-arrow-left me-2"></i> BACK TO HOME
    </a>
    

    <h1>Contact</h1>
    
    <?php if(isset($status) && $status == "success"): ?>
        <div class="alert alert-dark animate__animated animate__fadeIn">
            <i class="fas fa-check-circle me-2"></i> Message sent! I'll get back to you soon.
        </div>
    <?php endif; ?>

    <?php if(isset($error_msg)): ?>
        <div class="alert alert-danger"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="form-group">
            <input type="text" name="subject" class="form-control" placeholder="Subject">
        </div>
        <div class="form-group">
            <textarea name="message" class="form-control" rows="5" placeholder="Your Message" required></textarea>
        </div>
        
        <div class="mt-4">
            <button type="submit" class="btn-black shadow-sm">SEND MESSAGE</button>
        </div>
    </form>

    <footer class="mt-5 pt-5 text-muted border-top">
          <div class="column large-full ss-copyright">
                <span>© Copyright AbdulHassan 2025</span> 
                <span>Design by <a href="#">AbdulHassan</a></span>
            </div>
    </footer>
</div>
</body>
</html>