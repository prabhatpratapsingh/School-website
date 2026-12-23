<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <div class="background" aria-hidden="true">
        <div class="shape one"></div>
        <div class="shape two"></div>
    </div>

    <div class="container">
        <div class="register-card">
            <div class="left-side">
                <div class="logo"><i class="fa-solid fa-graduation-cap"></i></div>
                <h1>College Management System</h1>
                <p>Register your account and manage everything from one modern dashboard.</p>
            </div>

            <div class="right-side">
                <h2>Create Account</h2>
                <p class="subtitle">Welcome! Fill the details below.</p>

                <form method="POST" action="submit.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="">

                    <div class="profile">
                        <input type="file" id="profileInput" name="profile" accept="image/*" hidden>
                        <label for="profileInput" aria-label="Choose a profile image">
                            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" id="preview" alt="Profile preview">
                            <span class="camera"><i class="fa-solid fa-camera"></i></span>
                        </label>
                    </div>

                    <div class="mb-3">
                        <label for="sname">Full Name</label>
                        <input type="text" id="sname" name="sname" class="form-control" placeholder="Enter Full Name" autocomplete="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="course">Course</label>
                        <input type="text" id="course" name="course" class="form-control" placeholder="BCA / BBA / MCA" required>
                    </div>

                    <div class="mb-3">
                        <label for="mobile">Mobile</label>
                        <input type="tel" id="mobile" name="mobile" class="form-control" placeholder="Enter Mobile Number" autocomplete="tel" required>
                    </div>

                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter Email" autocomplete="email" required>
                    </div>

                    <div class="mb-4">
                        <label for="password">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Enter Password" autocomplete="new-password" required>
                            <button class="btn eye-btn" type="button" id="togglePassword" aria-label="Show password" aria-pressed="false">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button class="register-btn" type="submit" name="submit">Register</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const profileInput = document.getElementById('profileInput');
        const preview = document.getElementById('preview');
        const password = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');

        profileInput.addEventListener('change', () => {
            const [file] = profileInput.files;
            if (file) {
                preview.src = URL.createObjectURL(file);
            }
        });

        toggle.addEventListener('click', () => {
            const showPassword = password.type === 'password';
            password.type = showPassword ? 'text' : 'password';
            toggle.innerHTML = showPassword
                ? '<i class="fa-solid fa-eye-slash"></i>'
                : '<i class="fa-solid fa-eye"></i>';
            toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            toggle.setAttribute('aria-pressed', String(showPassword));
        });
    </script>
</body>
</html>
