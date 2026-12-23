<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EduNova Institute | Excellence in Education</title>

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

:root{
    --primary:#123c69;
    --secondary:#f4b942;
    --dark:#081c2f;
    --light:#f6f8fb;
    --text:#253746;
    --white:#ffffff;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    scroll-behavior:smooth;
}

body{
    font-family:'Poppins',sans-serif;
    color:var(--text);
    background:var(--white);
}

h1,h2,h3,h4,h5{
    font-family:'Montserrat',sans-serif;
}

.navbar{
    background:rgba(8,28,47,.97);
    padding:1vh 5vw;
}

.navbar-brand{
    color:white!important;
    font-size:1.5rem;
    font-weight:800;
    letter-spacing:.05em;
}

.navbar-brand span{
    color:var(--secondary);
}

.nav-link{
    color:#fff!important;
    margin-left:1.5vw;
    font-size:.9rem;
    transition:.3s;
}

.nav-link:hover{
    color:var(--secondary)!important;
}

.portal-btn{
    background:var(--secondary);
    color:var(--dark)!important;
    padding:.8vh 1.5vw!important;
    border-radius:2vw;
    font-weight:700;
}

.hero{
    min-height:92vh;
    background:
    linear-gradient(rgba(8,28,47,.72),rgba(8,28,47,.78)),
    url("https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=2000&q=80");
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    color:white;
}

.hero-content{
    max-width:55vw;
}

.hero-tag{
    color:var(--secondary);
    font-weight:700;
    letter-spacing:.15em;
    text-transform:uppercase;
    margin-bottom:2vh;
}

.hero h1{
    font-size:clamp(2.5rem,5vw,5rem);
    font-weight:800;
    line-height:1.05;
}

.hero h1 span{
    color:var(--secondary);
}

.hero p{
    font-size:1.1rem;
    line-height:1.8;
    margin:3vh 0;
    color:#e5edf4;
}

.hero-buttons{
    display:flex;
    gap:1vw;
    flex-wrap:wrap;
}

.btn-main{
    background:var(--secondary);
    border:none;
    color:var(--dark);
    padding:1.5vh 2vw;
    border-radius:.4vw;
    font-weight:700;
    text-decoration:none;
}

.btn-outline{
    border:1px solid white;
    color:white;
    padding:1.5vh 2vw;
    border-radius:.4vw;
    font-weight:600;
    text-decoration:none;
}

.btn-main:hover{
    background:white;
    color:var(--dark);
}

.btn-outline:hover{
    background:white;
    color:var(--dark);
}

.stats{
    background:var(--primary);
    color:white;
    padding:4vh 5vw;
}

.stat-box{
    text-align:center;
    border-right:1px solid rgba(255,255,255,.15);
}

.stat-box:last-child{
    border:none;
}

.stat-box i{
    color:var(--secondary);
    font-size:2rem;
}

.stat-number{
    font-size:2rem;
    font-weight:800;
    margin-top:1vh;
}

.section{
    padding:10vh 6vw;
}

.section-light{
    background:var(--light);
}

.section-title{
    text-align:center;
    margin-bottom:6vh;
}

.section-title small{
    color:var(--secondary);
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.15em;
}

.section-title h2{
    font-size:clamp(2rem,3vw,3rem);
    font-weight:800;
    color:var(--dark);
    margin-top:1vh;
}

.section-title p{
    max-width:50vw;
    margin:1.5vh auto 0;
    color:#687784;
}

.about-img{
    width:100%;
    height:60vh;
    object-fit:cover;
    border-radius:1vw;
}

.about-content{
    padding-left:3vw;
}

.about-content h2{
    font-size:2.5rem;
    color:var(--dark);
    font-weight:800;
}

.about-content p{
    line-height:1.9;
    color:#64727d;
}

.about-list{
    list-style:none;
    padding:0;
    margin-top:3vh;
}

.about-list li{
    margin-bottom:1.5vh;
    font-weight:500;
}

.about-list i{
    color:var(--secondary);
    margin-right:.7vw;
}

.course-card{
    background:white;
    border-radius:1vw;
    overflow:hidden;
    height:100%;
    box-shadow:0 1vh 3vh rgba(0,0,0,.07);
    transition:.3s;
    border:1px solid #edf0f3;
}

.course-card:hover{
    transform:translateY(-1vh);
    box-shadow:0 2vh 4vh rgba(0,0,0,.12);
}

.course-icon{
    height:18vh;
    background:var(--primary);
    color:var(--secondary);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:3rem;
}

.course-body{
    padding:3vh 2vw;
}

.course-body h4{
    color:var(--dark);
    font-weight:700;
}

.course-body p{
    color:#71808b;
    line-height:1.7;
}

.course-link{
    color:var(--primary);
    font-weight:700;
    text-decoration:none;
}

.faculty-card{
    background:white;
    border-radius:1vw;
    overflow:hidden;
    box-shadow:0 1vh 3vh rgba(0,0,0,.07);
    transition:.3s;
}

.faculty-card:hover{
    transform:translateY(-1vh);
}

.faculty-card img{
    width:100%;
    height:35vh;
    object-fit:cover;
}

.faculty-info{
    padding:2.5vh 1.5vw;
}

.faculty-info h5{
    color:var(--dark);
    font-weight:700;
}

.faculty-info p{
    color:#788690;
    margin:0;
}

.achievement{
    background:var(--dark);
    color:white;
    padding:4vh 3vw;
    border-radius:1vw;
    height:100%;
    transition:.3s;
}

.achievement:hover{
    transform:translateY(-.7vh);
}

.achievement i{
    font-size:2.5rem;
    color:var(--secondary);
}

.achievement h4{
    margin-top:2vh;
}

.achievement p{
    color:#b9c7d2;
    line-height:1.7;
}

.fee-table{
    background:white;
    border-radius:1vw;
    overflow:hidden;
    box-shadow:0 1vh 3vh rgba(0,0,0,.08);
}

.fee-table table{
    margin:0;
}

.fee-table thead{
    background:var(--primary);
    color:white;
}

.fee-table th,
.fee-table td{
    padding:2vh 1.5vw;
    vertical-align:middle;
}

.fee-table tbody tr:hover{
    background:#f4f7fa;
}

.campus-card{
    position:relative;
    overflow:hidden;
    border-radius:1vw;
    height:35vh;
}

.campus-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.5s;
}

.campus-card:hover img{
    transform:scale(1.08);
}

.campus-overlay{
    position:absolute;
    bottom:0;
    left:0;
    right:0;
    padding:3vh 2vw;
    color:white;
    background:linear-gradient(transparent,rgba(0,0,0,.85));
}

.news-card{
    background:white;
    border-radius:1vw;
    padding:3vh 2vw;
    height:100%;
    border-left:.3vw solid var(--secondary);
    box-shadow:0 1vh 3vh rgba(0,0,0,.06);
}

.news-date{
    color:var(--secondary);
    font-weight:700;
    font-size:.85rem;
}

.news-card h5{
    color:var(--dark);
    margin:1vh 0;
}

.news-card p{
    color:#71808b;
}

.cta{
    background:
    linear-gradient(rgba(18,60,105,.92),rgba(18,60,105,.92)),
    url("https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?auto=format&fit=crop&w=1800&q=80");
    background-size:cover;
    background-position:center;
    padding:10vh 6vw;
    color:white;
    text-align:center;
}

.cta h2{
    font-size:3rem;
    font-weight:800;
}

.cta p{
    max-width:50vw;
    margin:2vh auto 4vh;
    color:#dbe6ef;
}

.contact-box{
    background:white;
    padding:4vh 3vw;
    border-radius:1vw;
    box-shadow:0 1vh 3vh rgba(0,0,0,.06);
}

.contact-item{
    display:flex;
    gap:1vw;
    margin-bottom:3vh;
}

.contact-item i{
    font-size:1.5rem;
    color:var(--secondary);
}

.contact-item h6{
    color:var(--dark);
    margin-bottom:.5vh;
}

.contact-item p{
    color:#74818a;
    margin:0;
}

footer{
    background:#061522;
    color:#aebdca;
    padding:7vh 6vw 3vh;
}

.footer-brand{
    color:white;
    font-size:1.5rem;
    font-weight:800;
}

.footer-brand span{
    color:var(--secondary);
}

footer h5{
    color:white;
    margin-bottom:2vh;
}

footer ul{
    list-style:none;
    padding:0;
}

footer li{
    margin-bottom:1vh;
}

footer a{
    color:#aebdca;
    text-decoration:none;
}

footer a:hover{
    color:var(--secondary);
}

.footer-bottom{
    border-top:1px solid rgba(255,255,255,.1);
    margin-top:5vh;
    padding-top:3vh;
    text-align:center;
}

@media(max-width:991px){

    .navbar{
        padding:2vh 5vw;
    }

    .nav-link{
        margin-left:0;
        margin-top:1vh;
    }

    .portal-btn{
        display:inline-block;
        width:max-content;
        margin-top:1vh;
        border-radius:1vw;
    }

    .hero{
        min-height:85vh;
    }

    .hero-content{
        max-width:90vw;
    }

    .hero-buttons{
        gap:2vw;
    }

    .stat-box{
        border:none;
        margin-bottom:3vh;
    }

    .about-content{
        padding-left:0;
        margin-top:4vh;
    }

    .section{
        padding:8vh 5vw;
    }

    .section-title p{
        max-width:90vw;
    }

    .about-img{
        height:40vh;
    }

    .course-card,
    .faculty-card,
    .achievement,
    .news-card{
        margin-bottom:2vh;
    }

    .campus-card{
        margin-bottom:2vh;
    }

    .cta p{
        max-width:90vw;
    }
}

</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">

<div class="container-fluid">

<a class="navbar-brand" href="#">
Edu<span>Nova</span>
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarMenu">

<ul class="navbar-nav ms-auto align-items-lg-center">

<li class="nav-item">
<a class="nav-link" href="#home">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#about">About</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#courses">Courses</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#faculty">Faculty</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#achievements">Achievements</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#fees">Fees</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#campus">Campus</a>
</li>

<li class="nav-item">
<a class="nav-link portal-btn" href="login.php">
Student Portal
</a>
</li>

</ul>

</div>

</div>

</nav>


<section class="hero" id="home">

<div class="container">

<div class="hero-content">

<div class="hero-tag">
Welcome to EduNova Institute
</div>

<h1>
Where Knowledge
<br>
Creates <span>Tomorrow.</span>
</h1>

<p>
A modern institution committed to academic excellence,
innovation, leadership and the complete development of
future-ready students.
</p>

<div class="hero-buttons">

<a href="#about" class="btn-main">
Explore College
</a>

<a href="#courses" class="btn-outline">
Explore Programs
</a>

</div>

</div>

</div>

</section>


<section class="stats">

<div class="container-fluid">

<div class="row">

<div class="col-lg-3 col-6 stat-box">

<i class="bi bi-people-fill"></i>

<div class="stat-number">
5,000+
</div>

<div>
Students
</div>

</div>

<div class="col-lg-3 col-6 stat-box">

<i class="bi bi-person-workspace"></i>

<div class="stat-number">
250+
</div>

<div>
Faculty Members
</div>

</div>

<div class="col-lg-3 col-6 stat-box">

<i class="bi bi-award-fill"></i>

<div class="stat-number">
50+
</div>

<div>
Awards
</div>

</div>

<div class="col-lg-3 col-6 stat-box">

<i class="bi bi-building"></i>

<div class="stat-number">
25+
</div>

<div>
Years of Excellence
</div>

</div>

</div>

</div>

</section>


<section class="section" id="about">

<div class="container-fluid">

<div class="row align-items-center">

<div class="col-lg-6">

<img class="about-img"
src="https://images.unsplash.com/photo-1564981797816-1043664bf78d?auto=format&fit=crop&w=1200&q=80">

</div>

<div class="col-lg-6">

<div class="about-content">

<small class="text-uppercase fw-bold" style="color:#f4b942;">
About Our College
</small>

<h2>
Building Knowledge.
Building Character.
</h2>

<p>
EduNova Institute is a student-focused institution
dedicated to providing high-quality education in a
supportive and innovative environment.
</p>

<p>
Our academic approach combines classroom learning,
practical exposure, technology and industry interaction
to prepare students for real-world challenges.
</p>

<ul class="about-list">

<li>
<i class="bi bi-check-circle-fill"></i>
Modern learning environment
</li>

<li>
<i class="bi bi-check-circle-fill"></i>
Experienced faculty
</li>

<li>
<i class="bi bi-check-circle-fill"></i>
Industry-oriented curriculum
</li>

<li>
<i class="bi bi-check-circle-fill"></i>
Modern laboratories and campus facilities
</li>

</ul>

<a href="#" class="btn-main">
Know More About Us
</a>

</div>

</div>

</div>

</div>

</section>


<section class="section section-light" id="courses">

<div class="container-fluid">

<div class="section-title">

<small>Academics</small>

<h2>Explore Our Programs</h2>

<p>
Choose from undergraduate and postgraduate programs
designed to develop strong academic and professional skills.
</p>

</div>

<div class="row g-4">

<div class="col-lg-4 col-md-6">

<div class="course-card">

<div class="course-icon">
<i class="bi bi-laptop"></i>
</div>

<div class="course-body">

<h4>Bachelor of Computer Applications</h4>

<p>
Build strong foundations in programming, software
development, databases and modern technologies.
</p>

<a href="#" class="course-link">
View Program →
</a>

</div>

</div>

</div>


<div class="col-lg-4 col-md-6">

<div class="course-card">

<div class="course-icon">
<i class="bi bi-briefcase"></i>
</div>

<div class="course-body">

<h4>Bachelor of Business Administration</h4>

<p>
Develop management, leadership, communication and
entrepreneurial skills for the modern business world.
</p>

<a href="#" class="course-link">
View Program →
</a>

</div>

</div>

</div>


<div class="col-lg-4 col-md-6">

<div class="course-card">

<div class="course-icon">
<i class="bi bi-calculator"></i>
</div>

<div class="course-body">

<h4>Bachelor of Commerce</h4>

<p>
Learn accounting, finance, economics, taxation and
business operations through practical education.
</p>

<a href="#" class="course-link">
View Program →
</a>

</div>

</div>

</div>


<div class="col-lg-4 col-md-6">

<div class="course-card">

<div class="course-icon">
<i class="bi bi-cpu"></i>
</div>

<div class="course-body">

<h4>Bachelor of Information Technology</h4>

<p>
Explore networking, software engineering, cybersecurity
and emerging information technologies.
</p>

<a href="#" class="course-link">
View Program →
</a>

</div>

</div>

</div>


<div class="col-lg-4 col-md-6">

<div class="course-card">

<div class="course-icon">
<i class="bi bi-bar-chart-fill"></i>
</div>

<div class="course-body">

<h4>Master of Business Administration</h4>

<p>
Advance your leadership and strategic management
skills through practical business education.
</p>

<a href="#" class="course-link">
View Program →
</a>

</div>

</div>

</div>


<div class="col-lg-4 col-md-6">

<div class="course-card">

<div class="course-icon">
<i class="bi bi-code-slash"></i>
</div>

<div class="course-body">

<h4>Master of Computer Applications</h4>

<p>
Develop advanced skills in software engineering,
cloud computing, databases and application development.
</p>

<a href="#" class="course-link">
View Program →
</a>

</div>

</div>

</div>

</div>

</div>

</section>


<section class="section" id="faculty">

<div class="container-fluid">

<div class="section-title">

<small>Our People</small>

<h2>Meet Our Faculty</h2>

<p>
Experienced educators and professionals dedicated to
student success.
</p>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="faculty-card">

<img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=700&q=80">

<div class="faculty-info">

<h5>Dr. Priya Sharma</h5>

<p>Head of Computer Science</p>

<p>15+ Years Experience</p>

</div>

</div>

</div>


<div class="col-lg-3 col-md-6">

<div class="faculty-card">

<img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=700&q=80">

<div class="faculty-info">

<h5>Dr. Rajesh Mehta</h5>

<p>Professor of Management</p>

<p>18+ Years Experience</p>

</div>

</div>

</div>


<div class="col-lg-3 col-md-6">

<div class="faculty-card">

<img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=700&q=80">

<div class="faculty-info">

<h5>Prof. Anjali Patel</h5>

<p>Commerce Department</p>

<p>12+ Years Experience</p>

</div>

</div>

</div>


<div class="col-lg-3 col-md-6">

<div class="faculty-card">

<img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=700&q=80">

<div class="faculty-info">

<h5>Dr. Amit Shah</h5>

<p>Information Technology</p>

<p>14+ Years Experience</p>

</div>

</div>

</div>

</div>

</div>

</section>


<section class="section section-light" id="achievements">

<div class="container-fluid">

<div class="section-title">

<small>Excellence</small>

<h2>Our Achievements</h2>

<p>
A culture of excellence reflected through academic,
technical and extracurricular achievements.
</p>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="achievement">

<i class="bi bi-trophy-fill"></i>

<h4>Academic Excellence</h4>

<p>
Students consistently achieve outstanding results
in university examinations and academic competitions.
</p>

</div>

</div>


<div class="col-lg-4">

<div class="achievement">

<i class="bi bi-lightbulb-fill"></i>

<h4>Innovation & Projects</h4>

<p>
Student teams participate in hackathons, technical
competitions and innovation challenges.
</p>

</div>

</div>


<div class="col-lg-4">

<div class="achievement">

<i class="bi bi-people-fill"></i>

<h4>Student Development</h4>

<p>
Our students actively participate in sports, cultural
events, leadership activities and community initiatives.
</p>

</div>

</div>

</div>

</div>

</section>


<section class="section" id="fees">

<div class="container-fluid">

<div class="section-title">

<small>Admissions</small>

<h2>Fee Structure</h2>

<p>
Indicative annual fee structure. Replace these values
with the actual fees of your college.
</p>

</div>

<div class="fee-table">

<table class="table table-hover">

<thead>

<tr>
<th>Program</th>
<th>Duration</th>
<th>Tuition Fee / Year</th>
<th>Other Fees</th>
<th>Total</th>
</tr>

</thead>

<tbody>

<tr>
<td>BCA</td>
<td>3 Years</td>
<td>₹45,000</td>
<td>₹8,000</td>
<td><strong>₹53,000</strong></td>
</tr>

<tr>
<td>BBA</td>
<td>3 Years</td>
<td>₹42,000</td>
<td>₹8,000</td>
<td><strong>₹50,000</strong></td>
</tr>

<tr>
<td>B.Com</td>
<td>3 Years</td>
<td>₹35,000</td>
<td>₹7,000</td>
<td><strong>₹42,000</strong></td>
</tr>

<tr>
<td>MCA</td>
<td>2 Years</td>
<td>₹65,000</td>
<td>₹10,000</td>
<td><strong>₹75,000</strong></td>
</tr>

<tr>
<td>MBA</td>
<td>2 Years</td>
<td>₹80,000</td>
<td>₹10,000</td>
<td><strong>₹90,000</strong></td>
</tr>

</tbody>

</table>

</div>

</div>

</section>


<section class="section section-light" id="campus">

<div class="container-fluid">

<div class="section-title">

<small>Campus Life</small>

<h2>Experience Campus Life</h2>

<p>
A campus designed for learning, collaboration,
creativity and student development.
</p>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="campus-card">

<img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1000&q=80">

<div class="campus-overlay">

<h4>Modern Campus</h4>

<p>Spacious and student-friendly infrastructure.</p>

</div>

</div>

</div>


<div class="col-lg-4">

<div class="campus-card">

<img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1000&q=80">

<div class="campus-overlay">

<h4>Smart Classrooms</h4>

<p>Technology-enabled learning spaces.</p>

</div>

</div>

</div>


<div class="col-lg-4">

<div class="campus-card">

<img src="https://images.unsplash.com/photo-1576495199011-eb94736f05d6?auto=format&fit=crop&w=1000&q=80">

<div class="campus-overlay">

<h4>Student Activities</h4>

<p>Sports, clubs, events and cultural activities.</p>

</div>

</div>

</div>

</div>

</div>

</section>


<section class="section" id="news">

<div class="container-fluid">

<div class="section-title">

<small>Stay Updated</small>

<h2>Latest Announcements</h2>

<p>
Important college updates, events and notices.
</p>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="news-card">

<div class="news-date">
25 AUG 2026
</div>

<h5>Admissions Open for 2026-27</h5>

<p>
Applications are now open for selected undergraduate
and postgraduate programs.
</p>

<a href="#" class="course-link">
Read More →
</a>

</div>

</div>


<div class="col-lg-4">

<div class="news-card">

<div class="news-date">
18 AUG 2026
</div>

<h5>Annual Technical Festival</h5>

<p>
Students can register for technical competitions,
workshops and innovation events.
</p>

<a href="#" class="course-link">
Read More →
</a>

</div>

</div>


<div class="col-lg-4">

<div class="news-card">

<div class="news-date">
10 AUG 2026
</div>

<h5>Scholarship Applications</h5>

<p>
Eligible students can apply for available academic
and merit-based scholarships.
</p>

<a href="#" class="course-link">
Read More →
</a>

</div>

</div>

</div>

</div>

</section>


<section class="cta">

<h2>Start Your Journey With Us</h2>

<p>
Discover your potential, build your skills and prepare
yourself for a successful future.
</p>

<a href="#" class="btn-main">
Apply for Admission
</a>

</section>


<section class="section" id="contact">

<div class="container-fluid">

<div class="section-title">

<small>Get In Touch</small>

<h2>Contact Our College</h2>

</div>

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="contact-box">

<div class="row">

<div class="col-md-6">

<div class="contact-item">

<i class="bi bi-geo-alt-fill"></i>

<div>

<h6>Campus Address</h6>

<p>
EduNova Institute,<br>
University Road,<br>
Surat, Gujarat, India
</p>

</div>

</div>

</div>


<div class="col-md-6">

<div class="contact-item">

<i class="bi bi-telephone-fill"></i>

<div>

<h6>Phone</h6>

<p>
+91 98765 43210
</p>

</div>

</div>

</div>


<div class="col-md-6">

<div class="contact-item">

<i class="bi bi-envelope-fill"></i>

<div>

<h6>Email</h6>

<p>
info@edunova.edu.in
</p>

</div>

</div>

</div>


<div class="col-md-6">

<div class="contact-item">

<i class="bi bi-clock-fill"></i>

<div>

<h6>Office Hours</h6>

<p>
Monday - Saturday<br>
9:00 AM - 5:00 PM
</p>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</section>


<footer>

<div class="container-fluid">

<div class="row g-5">

<div class="col-lg-4">

<div class="footer-brand">
Edu<span>Nova</span>
</div>

<p class="mt-3">
Empowering students through education,
innovation and opportunity.
</p>

</div>


<div class="col-lg-2">

<h5>Explore</h5>

<ul>

<li><a href="#about">About</a></li>
<li><a href="#courses">Courses</a></li>
<li><a href="#faculty">Faculty</a></li>
<li><a href="#achievements">Achievements</a></li>

</ul>

</div>


<div class="col-lg-2">

<h5>Admissions</h5>

<ul>

<li><a href="#fees">Fee Structure</a></li>
<li><a href="#">Eligibility</a></li>
<li><a href="#">Apply Now</a></li>
<li><a href="#">Scholarships</a></li>

</ul>

</div>


<div class="col-lg-4">

<h5>Student Portal</h5>

<p>
Access your academic information, results,
fees, assignments and profile.
</p>

<a href="login.php" class="btn-main">
Student Login
</a>

</div>

</div>


<div class="footer-bottom">

<p>
© 2026 EduNova Institute. All Rights Reserved.
</p>

</div>

</div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>