<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Faculty</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #f4f7fc;
    font-family: 'Poppins', sans-serif;
    color: #1e293b;
}

.navbar-custom {
    background: #2563eb;
    color: white;
    padding: 15px 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,.12);
}

.logo {
    font-size: 22px;
    font-weight: 700;
}

.logo i {
    margin-right: 8px;
}

.back-btn,
.logout-btn {
    color: white;
    text-decoration: none;
    padding: 8px 15px;
    border-radius: 9px;
}

.back-btn:hover {
    background: rgba(255,255,255,.15);
    color: white;
}

.logout-btn {
    background: #dc2626;
}

.logout-btn:hover {
    background: #b91c1c;
    color: white;
}

.dashboard {
    padding: 35px;
}

.page-heading {
    margin-bottom: 25px;
}

.page-heading h2 {
    font-weight: 700;
    margin-bottom: 5px;
}

.page-heading p {
    color: #64748b;
    margin: 0;
}

.form-card {
    background: white;
    border-radius: 22px;
    padding: 35px;
    max-width: 950px;
    margin: auto;
    box-shadow: 0 10px 30px rgba(0,0,0,.07);
}

.form-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e2e8f0;
}

.form-title i {
    color: #2563eb;
    font-size: 24px;
}

.form-title h4 {
    margin: 0;
    font-weight: 700;
}

.form-label {
    font-weight: 600;
    margin-bottom: 8px;
}

.form-control,
.form-select {
    border-radius: 10px;
    padding: 11px 14px;
    border: 1px solid #dbe2ea;
}

.form-control:focus,
.form-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 .2rem rgba(37,99,235,.12);
}

.password-toggle {
    border: 1px solid #dbe2ea;
    border-left: 0;
    color: #2563eb;
}

.password-toggle:hover {
    background: #2563eb;
    color: white;
}

.image-input {
    padding: 9px 14px;
}

.profile-upload {
    text-align: center;
}

.profile-upload label {
    display: inline-block;
    position: relative;
    cursor: pointer;
}

.profile-preview {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid #2563eb;
    box-shadow: 0 10px 25px rgba(37, 99, 235, .25);
}

.camera-icon {
    position: absolute;
    right: 2px;
    bottom: 4px;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #2563eb;
    color: white;
    border: 3px solid white;
}

.save-btn {
    background: #2563eb;
    color: white;
    border: none;
    padding: 11px 22px;
    border-radius: 10px;
}

.save-btn:hover {
    background: #1d4ed8;
}

.cancel-btn {
    background: #e2e8f0;
    color: #334155;
    text-decoration: none;
    padding: 11px 22px;
    border-radius: 10px;
}

.cancel-btn:hover {
    background: #cbd5e1;
    color: #334155;
}

.footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
    font-size: 14px;
}

@media(max-width:768px) {
    .dashboard {
        padding: 20px 15px;
    }

    .navbar-custom {
        padding: 15px;
    }

    .logo {
        font-size: 17px;
    }

    .form-card {
        padding: 25px 18px;
    }
}
</style>
</head>

<body>

<nav class="navbar-custom d-flex justify-content-between align-items-center">

<div class="logo">
    <i class="fa-solid fa-graduation-cap"></i>
    College Management System
</div>

<div class="d-flex gap-2">

<a href="faculty_table.php" class="back-btn">
    <i class="fa-solid fa-arrow-left me-2"></i>
    Back
</a>

<a href="logout.php" class="logout-btn">
    <i class="fa-solid fa-right-from-bracket me-2"></i>
    Logout
</a>

</div>

</nav>

<div class="dashboard">

<div class="page-heading text-center">
    <h2>Add New Faculty</h2>
    <p>Enter faculty personal and professional information</p>
</div>

<div class="form-card">

<div class="form-title">
    <i class="fa-solid fa-user-tie"></i>
    <h4>Faculty Information</h4>
</div>

<form method="POST" enctype="multipart/form-data" action="faculty_submit.php">

<div class="profile-upload mb-4">

<input
    type="file"
    name="profile_image"
    id="profileImage"
    accept="image/*"
    hidden>

<label for="profileImage" aria-label="Choose a faculty profile image">
    <img
        src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
        id="profilePreview"
        class="profile-preview"
        alt="Faculty profile preview">
    <span class="camera-icon">
        <i class="fa-solid fa-camera"></i>
    </span>
</label>

<p class="text-muted small mt-2 mb-0">Click the image to add a profile picture (optional).</p>

</div>

<div class="row g-4">

<div class="col-md-6">

<label class="form-label">
    Faculty Name
</label>

<input
    type="text"
    name="fname"
    class="form-control"
    placeholder="Enter faculty name"
    required>

</div>

<div class="col-md-6">

<label class="form-label">
    Department
</label>

<input
    type="text"
    name="department"
    class="form-control"
    placeholder="Enter department">

</div>

<div class="col-md-6">

<label class="form-label">
    Mobile
</label>

<input
    type="text"
    name="mobile"
    class="form-control"
    placeholder="Enter mobile number">

</div>

<div class="col-md-6">

<label class="form-label">
    Email
</label>

<input
    type="email"
    name="email"
    class="form-control"
    placeholder="Enter email address"
    required>

</div>

<div class="col-md-6">

<label class="form-label">
    Password
</label>

<div class="input-group">
    <input
        type="password"
        name="password"
        id="password"
        class="form-control"
        placeholder="Enter password"
        autocomplete="new-password"
        required>
    <button
        type="button"
        class="btn password-toggle"
        id="togglePassword"
        aria-label="Show password"
        aria-pressed="false">
        <i class="fa-solid fa-eye"></i>
    </button>
</div>

</div>

</div>

<div class="d-flex justify-content-end gap-2 mt-4">

<a href="faculty_table.php" class="cancel-btn">
    Cancel
</a>

<button type="submit" class="save-btn" name="submit">
    <i class="fa-solid fa-plus me-2"></i>
    Submit
</button>

</div>

</form>

</div>

</div>

<div class="footer">
© 2026 College Management System
</div>

<script>
const profileImage = document.getElementById('profileImage');
const profilePreview = document.getElementById('profilePreview');

profileImage.addEventListener('change', () => {
    const [file] = profileImage.files;

    if (file) {
        profilePreview.src = URL.createObjectURL(file);
    }
});

const password = document.getElementById('password');
const togglePassword = document.getElementById('togglePassword');

togglePassword.addEventListener('click', () => {
    const showPassword = password.type === 'password';
    password.type = showPassword ? 'text' : 'password';
    togglePassword.innerHTML = showPassword
        ? '<i class="fa-solid fa-eye-slash"></i>'
        : '<i class="fa-solid fa-eye"></i>';
    togglePassword.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
    togglePassword.setAttribute('aria-pressed', String(showPassword));
});
</script>

</body>
</html>
