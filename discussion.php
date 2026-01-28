<?php
    include_once './db_connection.php';

    session_start();
    if(isset($_SESSION['id'])){
        $id = $_SESSION['id'];
    }

        $id = $_SESSION['id'] ?? null;
        $row = null;

    $sql = "SELECT * FROM acc_users WHERE id = '$id'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DiscussionHub</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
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
                                        <a href="./index.php" class=" menuitem" accesskey="h">Home</a>
                                    </li>
                                    <li class="menubox">
                                            <a href="#" class="special menuitem">Discussion Hub</a>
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
    <div class="discussionBox">
                    <!-- Filter Bar -->
            <div class="filterBox">
                <div class="filterBar">
                    <div class="dText">Discussion Filter</div>
                    <div class="dSearch">
                        <input type="text" id="searchBox" placeholder="Search discussion" class="searchBox">
                    </div>
                    <div class="dFilter">
                        <div class="fText active" data-topic="All">All Topic</div>
                        <div class="fText" data-topic="Academic">Academic</div>
                        <div class="fText" data-topic="Project">Project</div>
                        <div class="fText" data-topic="General">General</div>
                        <div class="fText" data-topic="Programming">Programming</div>
                        <div class="fText" data-topic="Research">Research</div>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Discussion Body -->
        <div class="discussbody">
            <div class="discussion">
                <div class="dTop">Discussion Topic</div>
                <div class="dBot">
                    <?php
                        $sql2 = "SELECT 
                            post.id AS id, 
                            post.caption AS caption, 
                            post.p_topic AS p_topic, 
                            post.p_text AS p_text, 
                            DATE_FORMAT(post.created_at, '%d/%m/%y') AS time_ago,
                            acc_users.fname AS fname,
                            acc_users.lname AS lname  
                        FROM 
                            post, acc_users 
                        WHERE 
                            post.au_id = acc_users.id 
                        ORDER BY 
                            post.id DESC";
                    $result2 = $conn->query($sql2);
                    if($result2->num_rows > 0){
                        while($row2 = $result2->fetch_assoc()){
                    ?>
                    <div class="postBox" data-topic="<?php echo $row2['p_topic']; ?>">
                        <div class="postA">
                            <?php echo $row2['caption'] ?>
                        </div>
                        <div class="postB">
                            <div>By <?php echo $row2['fname'] ?> <?php echo $row2['lname'] ?></div>
                            <div><?php echo $row2['time_ago'] ?></div>
                            <div class="topicS"><?php echo $row2['p_topic'] ?></div>
                        </div>
                        <div class="postC">
                            <?php echo $row2['p_text'] ?>
                        </div>
                        <?php 
                                $sql3 = "SELECT * FROM reply WHERE post_id = '$row2[id]'";
                                $result3 = $conn->query($sql3);
                                $countreply = $result3->num_rows;
                            ?>
                        <div class="postD">
                            <div class="dReply">
                                <div><?php echo $countreply; ?></div>
                                <div>replies</div>
                            </div>
                        </div>
                        <div class="postE">
                            <div class="toggleReplies" style="text-decoration: underline;">View replies</div>
                        </div>
                        <div class="replySection" style="display: none;">
                            <div class="replyInputBox">
                                <form class="replyForm" id="replyform-<?php echo $row2['id']; ?>" onsubmit="replySend(event, <?php echo $row2['id']; ?>)">
                                    <textarea name="reply" 
                                            id="reply_text-<?php echo $row2['id']; ?>" 
                                            placeholder="Write a reply..." 
                                            rows="1"></textarea>
                                    <input type="hidden" id="reply-post-id-<?php echo $row2['id']; ?>" value="<?php echo $row2['id']; ?>">
                                    <input type="hidden" id="reply-user-id-<?php echo $row2['id']; ?>" value="<?php echo $id; ?>">
                                    <button type="submit" class="replyBtn">Reply</button>
                                </form>
                            </div>
                            <div class="replyholder">
                                <?php 
                                    $sql4 = "SELECT 
                                                acc_users.fname AS fname, 
                                                acc_users.lname AS lname, 
                                                reply.re_text AS reply,
                                                DATE_FORMAT(reply.replied_at, '%d/%m/%y') AS rtime_ago 
                                                FROM reply, acc_users 
                                                WHERE reply.user_id = acc_users.id 
                                                AND reply.post_id = '$row2[id]' 
                                                ORDER BY reply.id DESC";
                                    $result4 = $conn->query($sql4);
                                    if($result4->num_rows > 0){
                                    while($row3 = $result4->fetch_assoc()){
                                ?>
                                <div class="replyBox">
                                    <div class="replyUser"><?php echo $row3['fname'] ?> <?php echo $row3['lname'] ?></div>
                                    <div class="replyDate"><?php echo $row3['rtime_ago'] ?></div>
                                    <div class="replyText">
                                        <?php echo $row3['reply'] ?>
                                    </div>
                                </div>
                                <?php
                                        }
                                    }
                                ?> 
                            </div>
                        </div>
                    </div>
                    <?php
                             }
                        }
                     ?>
                </div>
            </div>
            <div class="rightSide">
                <div class="rightTop">
                    <div class="popularTitle">
                        Popular posts
                    </div>
                    <div class="popularTopic">
                    <?php
                        $sql5 = "SELECT 
                                    post.caption AS caption, 
                                    DATE_FORMAT(post.created_at, '%d/%m/%y') AS time_ago,
                                    acc_users.fname AS fname,
                                    acc_users.lname AS lname, 
                                    COUNT(reply.id) AS reply_count
                                FROM 
                                    post
                                JOIN acc_users ON post.au_id = acc_users.id
                                LEFT JOIN reply ON post.id = reply.post_id
                                GROUP BY 
                                    post.id
                                ORDER BY 
                                    reply_count DESC
                                LIMIT 5";

                        $result5 = $conn->query($sql5);
                        if($result5->num_rows > 0){
                            while($row4 = $result5->fetch_assoc()){
                        ?>
                        <div class="ppTopic">
                            <div class="ppta"><?php echo $row4['caption'] ?></div>
                            <div class="pptb">
                                <div><?php echo $row4['fname'] ?> <?php echo $row4['lname'] ?></div>
                                <div><?php echo $row4['time_ago'] ?></div>
                            </div>
                        </div>
                        <?php
                                }
                            }
                        ?>
                    </div>
                </div>
                <div class="rightBot">
                    <div class="userTitle">
                        Top Responders
                    </div>
                    <div class="responderBox">
                    <?php
                        $sql6 = "SELECT 
                                    acc_users.fname AS fname,
                                    acc_users.lname AS lname,
                                    COUNT(reply.id) AS total_replies
                                FROM 
                                    reply
                                JOIN acc_users ON reply.user_id = acc_users.id
                                GROUP BY 
                                    reply.user_id
                                ORDER BY 
                                    total_replies DESC
                                LIMIT 9";

                        $result6 = $conn->query($sql6);
                        if($result6->num_rows > 0){
                            while($row5 = $result6->fetch_assoc()){
                        ?>
                        <div class="responderName"><?php echo $row5['fname'] ?> <?php echo $row5['lname'] ?></div>
                        <?php
                                }
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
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
                    <div ><a href="./index.php" class="social">Home</a></div>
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

        // view replies
        document.addEventListener("DOMContentLoaded", function () {
        const toggleButtons = document.querySelectorAll(".toggleReplies");

        toggleButtons.forEach(function (button) {
            button.addEventListener("click", function () {
                const replySection = this.parentElement.nextElementSibling;
                const isVisible = replySection.style.display === "block";

                replySection.style.display = isVisible ? "none" : "block";
                this.textContent = isVisible ? "View replies" : "Hide replies";
                });
            });
        });


        // Send replies
        function replySend(event, post_id) {
        event.preventDefault();

        let replyInput = document.getElementById(`reply_text-${post_id}`);
        let reply = replyInput ? replyInput.value.trim() : '';
        let user_id = document.getElementById(`reply-user-id-${post_id}`).value;

        if (user_id === '') {
            alert('Please login to reply');
            return;
        }

        if (reply === '') {
            alert('Please enter a reply');
            return;
        }

        let xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    let data = JSON.parse(this.responseText);
                    if (data.status === 'success') {
                        // Add reply to DOM instead of reloading
                        let replyHolder = replyInput.closest('.replySection').querySelector('.replyholder');

                        let replyBox = document.createElement('div');
                        replyBox.className = 'replyBox';
                        replyBox.innerHTML = `
                            <div class="replyUser">${data.fname} ${data.lname}</div>
                            <div class="replyDate">${data.date}</div>
                            <div class="replyText">${data.reply}</div>
                        `;
                        replyHolder.prepend(replyBox);

                        // Clear the textarea
                        replyInput.value = '';
                    } else {
                        alert(data.message);
                    }
                }
            };

            // Send via GET (or switch to POST if you want better security)
            let url = `./replied.php?reply=${encodeURIComponent(reply)}&post_id=${post_id}&user_id=${user_id}`;
            xmlhttp.open("GET", url, true);
            xmlhttp.send();
        }


        // Filter
        const searchInput = document.getElementById('searchBox');
        const filterButtons = document.querySelectorAll('.fText');
        const allPosts = document.querySelectorAll('.postBox');
        let selectedTopic = 'All';

        // Topic filter
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                selectedTopic = button.getAttribute('data-topic');
                filterPosts();
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
            });
        });

        // Search filter
        searchInput.addEventListener('input', () => {
            filterPosts();
        });

        // Core filter logic
        function filterPosts() {
            const keyword = searchInput.value.toLowerCase();

            allPosts.forEach(post => {
                const topic = post.getAttribute('data-topic');
                const text = post.innerText.toLowerCase();

                const matchesTopic = (selectedTopic === 'All' || topic === selectedTopic);
                const matchesSearch = text.includes(keyword);

                if (matchesTopic && matchesSearch) {
                    post.style.display = 'flex';
                } else {
                    post.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>