<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="0.8" fill="rgba(255,255,255,0.08)"/><circle cx="40" cy="80" r="1.2" fill="rgba(255,255,255,0.06)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15), 
                        0 0 0 1px rgba(255, 255, 255, 0.2);
            text-align: center;
            max-width: 520px;
            width: 90%;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
        }

        .container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s infinite;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shimmer {
            0%, 100% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            50% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .container > * {
            position: relative;
            z-index: 1;
        }

        h1 {
            font-size: 2.8rem;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .subtitle {
            color: #7f8c8d;
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            font-weight: 400;
        }

        .features {
            margin-bottom: 2.5rem;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .feature-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem 0.5rem;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.9);
        }

        .feature-icon {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .feature-item span:last-child {
            font-size: 0.9rem;
            font-weight: 600;
            color: #34495e;
            text-align: center;
        }

        .description {
            color: #5a6c7d;
            font-size: 0.95rem;
            line-height: 1.5;
            max-width: 400px;
            margin: 0 auto;
            font-style: italic;
        }

        .role-selection h2 {
            font-size: 1.6rem;
            color: #34495e;
            margin-bottom: 2rem;
            font-weight: 600;
        }

        .buttons {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 2px solid transparent;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn:nth-child(1) {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.3);
        }

        .btn:nth-child(2) {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            box-shadow: 0 8px 25px rgba(231, 76, 60, 0.3);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
        }

        .btn:nth-child(1):hover {
            box-shadow: 0 12px 35px rgba(52, 152, 219, 0.4);
        }

        .btn:nth-child(2):hover {
            box-shadow: 0 12px 35px rgba(231, 76, 60, 0.4);
        }

        .btn:active {
            transform: translateY(-1px);
        }

        .icon {
            margin-right: 0.5rem;
            font-size: 1.2em;
        }

        .medical-icons {
            position: absolute;
            top: 20px;
            right: 20px;
            opacity: 0.1;
            font-size: 3rem;
            color: #3498db;
        }

        .floating-shapes {
            position: fixed;
            pointer-events: none;
            z-index: -1;
        }

        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            width: 100px;
            height: 100px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        @media (max-width: 768px) {
            .container {
                padding: 2rem 1.5rem;
                margin: 1rem;
            }
            
            h1 {
                font-size: 2.2rem;
            }
            
            .btn {
                padding: 0.9rem 1.5rem;
                font-size: 1rem;
            }

            .feature-grid {
                grid-template-columns: 1fr;
                gap: 0.8rem;
            }

            .feature-item {
                padding: 0.8rem;
            }
        }

        @media (min-width: 768px) {
            .buttons {
                flex-direction: row;
                justify-content: center;
                gap: 1.5rem;
            }
            
            .btn {
                flex: 1;
                max-width: 180px;
            }
        }
    </style>
</head>
<body>
    <!-- Floating background shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="container">
        <!-- Medical icon decoration -->
        <div class="medical-icons">⚕️</div>
        
        <h1>Doctoraa</h1>
        <p class="subtitle">Advanced Healthcare Management Platform</p>
        
        <div class="features">
            <div class="feature-grid">
                <div class="feature-item">
                    <span class="feature-icon">🏥</span>
                    <span>Smart Appointments</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">📊</span>
                    <span>Health Records</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">💊</span>
                    <span>Prescription Management</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">📱</span>
                    <span>24/7 Access</span>
                </div>
            </div>
            <p class="description">
                Streamline your healthcare experience with our comprehensive digital platform. 
                Connecting patients and doctors for better health outcomes through technology.
            </p>
        </div>
        
        <div class="role-selection">
            <h2>Select Your Role</h2>
            <div class="buttons">
                <a href="doctor/login.php" class="btn">
                    <span class="icon">👨‍⚕️</span>Doctor
                </a>
                <a href="patient/login.php" class="btn">
                    <span class="icon">👤</span>Patient
                </a>
            </div>
        </div>
    </div>
</body>
</html>