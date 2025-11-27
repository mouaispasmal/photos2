<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popup Login Form</title>
    <style>
        /* Style général */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f4f4;
        }

        h1 {
            margin: 20px 0;
        }

        /* Boutons de déclenchement */
        .btn-start,
        .profile-icon {
            cursor: pointer;
            background-color: #6c5ce7;
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 16px;
            margin: 10px;
            text-align: center;
            display: inline-block;
        }

        .btn-start:hover,
        .profile-icon:hover {
            background-color: #5a4dbf;
        }

        .profile-icon {
            border-radius: 50%;
            padding: 10px;
        }

        /* Style du popup (modal) */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: #fff;
            width: 90%;
            max-width: 400px;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            position: relative;
            text-align: center;
        }

        .modal-content h2 {
            margin-bottom: 20px;
        }

        .modal-content .close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 20px;
            cursor: pointer;
            color: #333;
        }

        .social-login {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .social-login button {
            flex: 1;
            margin: 0 5px;
            padding: 10px;
            font-size: 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .social-login .google {
            background: #4285F4;
            color: #fff;
        }

        .social-login .facebook {
            background: #4267B2;
            color: #fff;
        }

        .social-login button:hover {
            opacity: 0.9;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #6c5ce7;
            outline: none;
        }

        .login-btn {
            background-color: #6c5ce7;
            color: #fff;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .login-btn:hover {
            background-color: #5a4dbf;
        }

        .signin-link {
            margin-top: 15px;
            font-size: 14px;
        }

        .signin-link a {
            color: #6c5ce7;
            text-decoration: none;
        }

        .signin-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <h1>Photo Gallery</h1>
    <button class="btn-start">LET'S GET STARTED</button>
    <button class="profile-icon">👤</button>

    <!-- Popup Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2>GET STARTED</h2>
            <div class="social-login">
                <button class="google">Sign in with Google</button>
                <button class="facebook">Sign in with Facebook</button>
            </div>
            <p>or</p>
            <form>
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" placeholder="Jeanne Dupont">
                </div>
                <div class="form-group">
                    <label for="email">E-mail address</label>
                    <input type="email" id="email" placeholder="jeanne.dupont@contact.fr">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="Z8@jer90">
                </div>
                <button type="submit" class="login-btn">LOG IN</button>
            </form>
            <p class="signin-link">Already have an account? <a href="#">Sign in</a></p>
        </div>
    </div>

    <script>
        // Récupération des éléments
        const modal = document.getElementById('loginModal');
        const openModalBtns = document.querySelectorAll('.btn-start, .profile-icon');
        const closeModal = document.getElementById('closeModal');

        // Ouvrir le modal
        openModalBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                modal.classList.add('active');
            });
        });

        // Fermer le modal
        closeModal.addEventListener('click', () => {
            modal.classList.remove('active');
        });

        // Fermer le modal en cliquant en dehors
        window.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.classList.remove('active');
            }
        });
    </script>

</body>
</html>
