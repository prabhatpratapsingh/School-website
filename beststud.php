<section class="top-students-section">

    <div class="top-heading">
        <span>🏆 STUDENT SPOTLIGHT</span>
        <h2>Our Top Performers</h2>
        <p>Celebrating students who are going above and beyond.</p>
    </div>

    <div class="top-students">

        <div class="student-box">
            <div class="rank">2</div>

            <img src="https://i.pravatar.cc/150?img=12">

            <h3>Rahul Sharma</h3>
            <p>BCA • Semester 6</p>

            <div class="score">
                <strong>9.52</strong>
                <small>CGPA</small>
            </div>

            <span>Academic Excellence</span>
        </div>


        <div class="student-box winner">

            <div class="crown">👑</div>

            <div class="rank">1</div>

            <img src="https://i.pravatar.cc/150?img=11">

            <h3>Arjun Patel</h3>
            <p>BCA • Semester 6</p>

            <div class="score">
                <strong>9.81</strong>
                <small>CGPA</small>
            </div>

            <span>🏆 College Topper</span>
        </div>


        <div class="student-box">
            <div class="rank">3</div>

            <img src="https://i.pravatar.cc/150?img=47">

            <h3>Priya Shah</h3>
            <p>B.Com • Semester 6</p>

            <div class="score">
                <strong>9.41</strong>
                <small>CGPA</small>
            </div>

            <span>Academic Excellence</span>
        </div>

    </div>

    <div class="motivation">
        <i>“Your name could be here next.”</i>
    </div>

</section>


<style>

.top-students-section{
    padding:8vh 6vw;
    background:#f6f8fb;
    text-align:center;
}

.top-heading span{
    color:#f4b942;
    font-size:.8rem;
    font-weight:700;
    letter-spacing:.15em;
}

.top-heading h2{
    margin-top:1vh;
    color:#081c2f;
    font-size:2.5rem;
    font-weight:800;
}

.top-heading p{
    color:#71808b;
    margin-bottom:5vh;
}

.top-students{
    display:flex;
    justify-content:center;
    align-items:end;
    gap:2vw;
    flex-wrap:wrap;
}

.student-box{
    width:26%;
    min-width:250px;
    background:white;
    padding:4vh 2vw;
    border-radius:1vw;
    position:relative;
    box-shadow:0 1vh 3vh rgba(0,0,0,.07);
    transition:.4s;
}

.student-box:hover{
    transform:translateY(-1vh);
    box-shadow:0 2vh 4vh rgba(0,0,0,.13);
}

.student-box.winner{
    border-top:.5vh solid #f4b942;
    transform:translateY(-2vh);
}

.student-box.winner:hover{
    transform:translateY(-3vh);
}

.student-box img{
    width:11vh;
    height:11vh;
    border-radius:50%;
    object-fit:cover;
    border:.4vh solid #f4b942;
}

.rank{
    position:absolute;
    top:2vh;
    left:1.5vw;
    width:4vh;
    height:4vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#123c69;
    color:white;
    border-radius:50%;
    font-weight:700;
}

.crown{
    font-size:2rem;
    margin-bottom:1vh;
}

.student-box h3{
    margin-top:2vh;
    color:#081c2f;
    font-size:1.2rem;
}

.student-box p{
    color:#788691;
    font-size:.85rem;
}

.score{
    margin:2vh 0;
}

.score strong{
    color:#123c69;
    font-size:2.2rem;
    font-weight:800;
}

.score small{
    color:#788691;
    margin-left:.5vw;
}

.student-box span{
    background:#fff4d2;
    color:#8a6500;
    padding:.7vh 1vw;
    border-radius:2vw;
    font-size:.75rem;
    font-weight:600;
}

.motivation{
    margin-top:5vh;
    color:#123c69;
    font-size:1.1rem;
    font-weight:600;
}

@media(max-width:768px){

    .student-box{
        width:90%;
    }

    .student-box.winner{
        transform:none;
    }

    .student-box.winner:hover{
        transform:translateY(-1vh);
    }

}

</style>