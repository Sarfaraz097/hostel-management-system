ails on the <?php
    session_start();
    include('../includes/dbconn.php');
    if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $password = md5($password);
    $stmt=$mysqli->prepare("SELECT username,email,password,id FROM admin WHERE (userName=? OR email=?) and password=? ");
		$stmt->bind_param('sss',$username,$username,$password);
		$stmt->execute();
		$stmt -> bind_result($username,$username,$password,$id);
		$rs=$stmt->fetch();
		$_SESSION['id']=$id;
		if($rs){
			header("location:dashboard.php");
				} else {
					$login_error = "Invalid Username/Email or password";
				}
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Hostelium</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon.png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #22c55e);
            z-index: 1001;
            transition: width 0.3s ease;
        }
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f5f7fa 0%, #0f172a 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }
        .preloader.hidden {
            opacity: 0;
            visibility: hidden;
        }
        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255,255,255,0.2);
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .preloader-text {
            margin-top: 1.5rem;
            font-size: 1.3rem;
            color: white;
            font-weight: 500;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .login-container {
            min-height: 100vh;
            position: relative;
            background: linear-gradient(135deg, #f5f7fa 0%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .login-wrapper {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            padding: 3rem;
            max-width: 450px;
            width: 100%;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.8s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-logo h1 {
            background: linear-gradient(135deg, #3b82f6, #22c55e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .login-logo p {
            color: #0f172a;
            opacity: 0.8;
            font-size: 1rem;
        }
        .form-group {
            margin-bottom: 1.8rem;
            position: relative;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.7rem;
            color: #0f172a;
            font-weight: 500;
            font-size: 0.95rem;
        }
        .form-group input {
            width: 100%;
            padding: 1.2rem 1rem 1.2rem 3rem;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.8);
        }
        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
            background: white;
            transform: translateY(-2px);
        }
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.2rem;
        }
        .login-btn {
            width: 100%;
            padding: 1.3rem;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }
        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(59,130,246,0.4);
        }
        .login-btn:active {
            transform: translateY(-1px);
        }
        .error-msg {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 500;
            animation: shake 0.5s ease;
            display: none;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        .back-link {
            text-align: center;
            margin-top: 2rem;
        }
        .back-link a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .back-link a:hover {
            color: #22c55e;
        }
        @media (max-width: 576px) {
            .login-wrapper {
                margin: 1rem;
                padding: 2rem 1.5rem;
            }
            .login-logo h1 {
                font-size: 2rem;
            }
        }
        .bg-slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        .bg-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1s ease;
        }
        .bg-slide.active {
            opacity: 1;
        }
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(15,23,42,0.6), rgba(15,23,42,0.8));
        }
    </style>
</head>
<body>
    <!-- Progress Bar -->
    <div class="progress-bar"></div>
    
    <!-- Preloader -->
    <div class="preloader">
        <div class="spinner"></div>
        <div class="preloader-text">Loading Admin Panel...</div>
    </div>

    <div class="login-container">
        <div class="bg-slider">
            <div class="bg-slide active" style="background-image: url('../assets/images/hostel.jpg');"></div>
            <div class="bg-slide" style="background-image: url('../assets/images/room.jpg');"></div>
            <div class="bg-slide" style="background-image: url('../assets/images/food.jpg');"></div>
            <div class="bg-slide" style="background-image: url('../assets/images/dining.jpg');"></div>
            <div class="bg-slide" style="background-image: url('../assets/images/corridor.jpg');"></div>
            <div class="overlay"></div>
        </div>
        
        <div class="login-wrapper">
            <?php if(isset($login_error)): ?>
                <div class="error-msg" id="errorMsg"><?php echo $login_error; ?></div>
            <?php endif; ?>
            
            <div class="login-logo">
                <h1>Hostelium Admin</h1>
                <p>Secure Admin Login Portal</p>
            </div>

            <form method="POST" id="loginForm">
                <div class="form-group">
                    <label for="username">Email or Username <span style="color: #ef4444;">*</span></label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="username" name="username" required placeholder="Enter email or username">
                </div>
                
                <div class="form-group">
                    <label for="password">Password <span style="color: #ef4444;">*</span></label>
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>
                
                <button type="submit" name="login" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="back-link">
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i> Back to Homepage
                </a>
            </div>
        </div>
    </div>

    <script>
        // Preloader
        window.addEventListener('load', () => {
            document.querySelector('.preloader').classList.add('hidden');
        });

        // Background slider
        const bgSlides = document.querySelectorAll('.bg-slide');
        let currentBg = 0;
        setInterval(() => {
            bgSlides[currentBg].classList.remove('active');
            currentBg = (currentBg + 1) % bgSlides.length;
            bgSlides[currentBg].classList.add('active');
        }, 4000);

        // Progress bar
        window.addEventListener('scroll', () => {
            const scrolled = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
            document.querySelector('.progress-bar').style.width = scrolled + '%';
        });

        // Form validation & animation
        document.getElementById('loginForm').addEventListener('submit', (e) => {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            
            if (!username || password.length < 6) {
                e.preventDefault();
                document.getElementById('errorMsg') ? 
                    document.getElementById('errorMsg').style.display = 'block' : 
                    alert('Please enter valid username/email and password (min 6 chars)');
                return false;
            }
        });

        // Input focus effects
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.style.transform = 'scale(1.02)';
            });
            input.addEventListener('blur', () => {
                input.parentElement.style.transform = 'scale(1)';
            });
        });

        // Show error on page load if exists
        <?php if(isset($login_error)): ?>
        document.getElementById('errorMsg').style.display = 'block';
        <?php endif; ?>
    </script>
</body>
</html>

