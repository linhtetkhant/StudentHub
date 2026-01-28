<?php
    session_start();
    if(isset($_SESSION['id'])){
        $id = $_SESSION['id'];
    }

    $_servername = "localhost";
    $_username = "root";
    $_password = "";
    $_dbname = "recipes_collection";

    $_conn = new mysqli($_servername, $_username, $_password, $_dbname);

    if ($_conn->connect_error) {
    die("Connection failed: " . $_conn->connect_error);
    }

    $sql = "SELECT * FROM recipe ORDER BY id LIMIT 10";
    $result = $_conn->query($sql);
    $row = $result->fetch_all(MYSQLI_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!--pop noti-->
        <div class="alert d-none justify-content-between align-items-center" id="noti_box">
            <div class="noti_text">Something is wrong</div>
            <button class="btn btn-primary" onclick="popoff()">OK</button>
        </div>

    <header>
        <div class="firstNav">
            <div class="logobox">
                <div class="logoboxitem">
                    <div class="logo">StudentHub </div>
                    <div class="open_bar"><button class="osideBar" type="button" onclick="openBar()"><i class="fa-solid fa-bars"></i></button></div>
                    <div class="menuNav">
                        <nav class="navi" id="navi">
                                <ul>
                                    <div class="close_bar menubox">
                                        <button class="csideBar" onclick="closeBar()"><i class="fa-solid fa-xmark"></i></button>
                                    </div> 
                                    <li class="menubox">
                                        <a href="./index.php" class="special menuitem" accesskey="h">Home</a>
                                    </li>
                                    <li class="menubox">
                                            <a href="./discussion.php" class="menuitem">Discussion Hub</a>
                                    </li>
                                    <?php if (isset($_SESSION['id'])): ?>
                                    <li class="menubox">
                                            <a href="./mypost.php" class="menuitem">My Posts</a>
                                    </li>
                                    <?php endif; ?>
                                    <li class="menubox">
                                        <a href="./contact_us.html" class="menuitem">Contact Us</a>
                                    </li>
                                </ul>
                            </nav>
                        
                    </div>
                </div>      
            </div>
            <div class="accountContainer">
                <div class="signInbar <?php if(isset($_SESSION['id'])){echo 'hide';} ?>">
                    <div class="signIn">
                        <a href="./login.html">Log In</a>
                    </div>
                </div>

                <div class="dropdown useracc <?php if(!isset($_SESSION['id'])){echo 'hide';} ?>">
                    <button class="btn  dropdown-toggle profileIcon" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                      Profile
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="profileDropdown">
                      <li><a class="dropdown-item" href="./profile_update.php">Edit</a></li>
                      <li><a class="dropdown-item" href="./logout.php">Log Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <hr>
    </header>

    
        <div class="mainbody">
            <div class="feature">
                Student Discussion Hub
                <div class="hrbox"><hr></div>
            </div>
            <div class="body1">
                <div class="imageBox">
                    <img src="./profilepicture/students-desk-working-together-HP.jpg" alt="">
                </div>
            </div>
            <div class="hrbox"><hr></div>

            <div class="body2">
                <div class="f-mission">StudentHub's Mission</div>
                <div class="mission-container">
                    <div class="mission-box mission1">
                        <p>StudentHub</p>
                        <h2>Student Voices</h2>
                        <p>We believe every student has a voice worth hearing. At StudentHub, we create safe, inclusive spaces where students can share ideas, ask questions, and engage in meaningful conversations.</p>
                        <p>By StudentHub's team</p>
                    </div>
                    <div class="mission-box mission1">
                        <p>StudentHub</p>
                        <h2>Collaboration Hub</h2>
                        <p>We foster a culture of teamwork and peer support. Whether it's study groups, project discussions, or shared goals, StudentHub connects learners to learn from one another and succeed together.</p>
                        <p>By StudentHub's team</p>
                    </div>
                    <div class="mission-box mission1">
                        <p>StudentHub</p>
                        <h2>Think Debate</h2>
                        <p>StudentHub is dedicated to sparking critical thinking and healthy debate. We encourage students to explore diverse viewpoints, challenge assumptions, and grow intellectually through engaging conversations.</p>
                        <p>By StudentHub's team</p>
                    </div>
                </div>
            </div>
            <div class="hrbox"><hr></div>
            <div class="body3">
                <div class="about_body">
                    <div class="about_left">
                        <h1>About Us - StudentHub</h1>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;Welcome to StudentHub, the ultimate online community for students to connect, collaborate, and share ideas! Our platform is designed to foster meaningful discussions across a variety of subjects, from academics to personal development.</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;At StudentHub, we believe that learning doesn't just happen in the classroom. Our goal is to provide an inclusive, supportive environment where students can learn from each other, share experiences, and grow together.</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;Our vision is to empower students by creating a hub that is not only informative but also engaging and fun. We understand the challenges students face, and we are committed to making education more accessible and collaborative.</p>
                    </div>
                    <div class="about_right">
                        <div class="about_image">
                        <img src="./profilepicture/about-us.jpg" alt="about_us">
                        </div>
                    </div>
                </div> 
            </div>
            <div class="hrbox"><hr></div>

        </div>
    
    <!-- Cookie Consent Banner -->
    <div id="cookieConsent">
        <span>We use cookies to enhance your experience on our website. By continuing to browse, you agree to our use of cookies.</span>
        <button id="acceptCookies" class="btn btn-primary btn-sm">Accept</button>
        <button id="declineCookies" class="btn btn-secondary btn-sm">Decline</button>
    </div>

    <!-- Footer-->
    <footer>
        <div class="footerBox">
            <div class="footerChild">
                <div class="specialbox">
                    <div class="specialh">StudentHub</div>
                    <p>Connecting students through meaningful discussions and collaborative learning. Share knowledge, ask questions, and build your academic community.</p>
                </div>
                <div class="specialbox">
                    <div class="specialh">Contact</div>
                    <div class="social">info@studinthub.com</div>
                    <div class="social">+959-123-456-789</div>
                </div>
                <div class="specialbox">
                    <div class="specialh">Pages</div>
                    <div ><a href="#" class="social">Home</a></div>
                    <div ><a href="./discussion.php" class="social">Discussion Hub</a></div>
                    <?php if (isset($_SESSION['id'])): ?>                   
                    <div ><a href="./mypost.php" class="social">My Post</a></div>
                    <?php endif; ?>
                    <div ><a href="./contact_us.html" class="social">Contact Us</a></div>
                </div>
                <div class="specialbox">
                    <div class="specialh">Terms and conditions</div>
                    <div ><a href="./privacy.html" class="social">Privacy policy</a></div>
                    <div ><a href="./cookie.html" class="social">Cookie information</a></div>
                    <div ><a href="./useragreement.html" class="social">User agreement</a></div>
                    <div ><a href="./termofservice.html" class="social">Terms of service</a></div>
                </div>
            </div>
        </div>
        <div class="copyright">
               <div>© 2025 StudentHub. All rights reserved.</div> 
        </div>
    </footer>
    
    <!-- Bootstrap JS and Custom JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        //SideBar on and off
        const navi = document.getElementById("navi");
        const body = document.body;
          
        //side bar on
        function openBar(){
            document.getElementById('navi').addEventListener('click', function (e) {
                e.preventDefault();
            });
            document.querySelectorAll('.menubox a').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.location.href = this.getAttribute('href');
                });
            });
            navi.style.display = "block";
            body.style.overflow ="hidden";
        
        }

        //side bar off
        function closeBar(){
            navi.style.display = "none";
            body.style.overflow ="auto";
        }

        //
        window.addEventListener("resize" ,() =>{
            if(window.innerWidth > 950) {
                navi.style.display = "block";
            } else{
                navi.style.display = "none";
            }
        
        });

        // Cookie Consent Logic
        document.addEventListener("DOMContentLoaded", function() {
            const cookieConsent = document.getElementById("cookieConsent");
            const acceptCookies = document.getElementById("acceptCookies");
            const declineCookies = document.getElementById("declineCookies");

            // Check if user has already consented
            if (!localStorage.getItem("cookieConsent")) {
                cookieConsent.style.display = "block"; // Show the banner
            }

            // Accept Cookies
            acceptCookies.addEventListener("click", function() {
                localStorage.setItem("cookieConsent", "accepted");
                cookieConsent.style.display = "none";
                // Add your code to enable cookies here
                console.log("Cookies accepted.");
            });

            // Decline Cookies
            declineCookies.addEventListener("click", function() {
                localStorage.setItem("cookieConsent", "declined");
                cookieConsent.style.display = "none";
                // Add your code to disable cookies here
                console.log("Cookies declined.");
            });
        });

        //popup box noti off
        function popoff() {
            document.getElementById('noti_box').classList.add('d-none');
            document.getElementById('noti_box').classList.remove('d-flex');
        }
    </script>
</body>
</html>