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
    <title>MyPost</title>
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
                                            <a href="./discussion.php" class=" menuitem">Discussion Hub</a>
                                    </li>
                                    <?php if (isset($_SESSION['id'])): ?>
                                    <li class="menubox">
                                            <a href="#" class="special menuitem">My Posts</a>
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
    <div class="mpContainer">

        <div class="mpAllPost">
            <div class="mpdiscussion">
                <div class="mpTop">
                    <div class="mtLeft">Manage your post</div>
                    <div class="mtRight">
                        <div class="history active" data-type="my">My post</div>
                        <div class="history" data-type="replied">Replied post</div>
                    </div>
                </div>
                <div class="mpBot">
                <?php
                    $sql2 ="SELECT 
                                post.id AS id, 
                                post.caption AS caption, 
                                post.p_topic AS p_topic, 
                                post.p_text AS p_text,
                                post.au_id AS author_id,
                                acc_users.fname AS fname,
                                acc_users.lname AS lname,  
                                DATE_FORMAT(post.created_at, '%d/%m/%y') AS time_ago
                            FROM post
                            JOIN acc_users ON post.au_id = acc_users.id
                            WHERE post.au_id = $id
                                OR post.id IN (
                                    SELECT post_id FROM reply WHERE user_id = $id
                                )
                            GROUP BY post.id
                            ORDER BY post.created_at DESC";
                    $result2 = $conn->query($sql2);
                    if($result2->num_rows > 0){
                        while($row2 = $result2->fetch_assoc()){
                            $source = ($row2['author_id'] == $id) ? 'my' : 'replied';        
                ?>
                    <div class="mppostBox" data-source="<?php echo $source; ?>">
                        <div class="mppostA">
                            <?php echo $row2['caption']; ?>
                            <?php if ($row2['author_id'] == $id): ?>
                                <button class="btn btn-sm btn-outline-danger delete-post-btn" 
                                        data-post-id="<?php echo $row2['id']; ?>">
                                        <i class="fas fa-trash"></i> Delete
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="mppostB">
                            <div>By <?php echo $row2['fname']; ?> <?php echo $row2['lname']; ?></div>
                            <div><?php echo $row2['time_ago']; ?></div>
                            <div class="mptopicS"><?php echo $row2['p_topic']; ?></div>
                        </div>
                        <div class="mppostC">
                            <?php echo $row2['p_text']; ?>
                        </div>
                        <?php 
                                $sql3 = "SELECT * FROM reply WHERE post_id = '$row2[id]'";
                                $result3 = $conn->query($sql3);
                                $countreply = $result3->num_rows;
                            ?>
                        <div class="mppostD">
                            <div class="mpreplyBox">
                                <div><?php echo $countreply; ?></div>
                                <div>replies</div>
                            </div>
                        </div>
                        <div class="mppostE">
                            <div class="toggleReplies" style="text-decoration: underline;">View replies</div>
                        </div>
                        <div class="replySection" style="display: none;">
                            <div class="replyholder">
                                <?php 
                                    $sql4 = "SELECT 
                                        reply.id AS id,
                                        reply.user_id AS user_id,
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
                                    <div class="replyUser">
                                        <?php echo $row3['fname'] ?> 
                                        <?php echo $row3['lname'] ?> 
                                        <?php if ($_SESSION['id'] == $row2['author_id'] || $_SESSION['id'] == $row3['user_id']): ?>
                                            <button class="btn btn-sm btn-outline-danger delete-reply-btn" 
                                                    data-reply-id="<?php echo $row3['id']; ?>"
                                                    data-post-id="<?php echo $row2['id']; ?>">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                    <?php endif; ?>
                                    </div>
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
        </div>
        <div class="pwBox">
            <div class="mpProfilebox">
                <div class="mpProfile">
                    <?php
                        $sql5 = "SELECT 
                            acc_users.fname AS fname,
                            acc_users.lname AS lname,
                            acc_users.profileimage As pimage,
                            COUNT(DISTINCT post.id) AS post_count,
                            COUNT(reply.id) AS reply_on_my_posts
                        FROM acc_users
                        LEFT JOIN post ON acc_users.id = post.au_id
                        LEFT JOIN reply ON reply.post_id = post.id
                        WHERE acc_users.id = $id";
                        $result5 = $conn->query($sql5);
                        if($result5->num_rows > 0){
                            $row4 = $result5->fetch_assoc();
                        }
                    ?>
                    <div class="pMagebox">
                    <div class="pMage">
                        <?php if (empty($row4['pimage'])) : ?>
                            <img src="./profilepicture/simpleprofile.jfif" alt="Default profile">
                        <?php else : ?>
                            <img src="./profilepicture/<?php echo $row4['pimage']; ?>" alt="User profile">
                        <?php endif; ?>
                    </div>
                    </div>
                    <div class="pNamebox">
                        <div class="pName"><?php echo $row4['fname']; ?> <?php echo $row4['lname']; ?></div>
                        <div class="pDatabox">
                            <div class="pData">
                                <div><?php echo $row4['post_count']; ?></div> 
                                <div>posts</div>
                            </div>
                            <div class="pData">
                                <div><?php echo $row4['reply_on_my_posts']; ?></div> 
                                <div>replies</div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="mpWpost">
                <div class="mwtitle">
                    Create your post
                </div>
                <div class="mwPostbox">
                    <?php if(isset($_SESSION['id'])): ?>
                    <form action="./post.php" enctype="multipart/form-data" method="POST" class="mwPost">
                        <div class="wpostChild">
                            <label for="caption">What do yo want to ask?</label>
                            <input type="text" name="caption" id="caption" class="caption" placeholder="Type here...">
                        </div>
                        <div class="wpostChild">
                            <label for="p_topic">Choose Topic</label> 
                            <select name="p_topic" id="p_topic" class="ptopic">
                                <option value="General">General</option>
                                <option value="Academic">Academic</option>
                                <option value="Project">Project</option>
                                <option value="Programming">Programming</option>
                                <option value="Research">Research</option>
                            </select>
                        </div>
                        <div class="wpostChild">
                            <label for="p_text">Please provide full details about what you want to ask.</label>
                            <textarea name="p_text" style="height: 100px; resize: none; padding: 10px;" placeholder ="Type here..." id="p_text"></textarea>

                        </div>
                        <div>
                            <button type="submit" class="postbtn">Create Post</button>
                        </div>
                    </form>
                    <?php else: ?>
                    <div>
                        <h5>Log in to create a post.</h5>
                    </div>
                    <?php endif; ?>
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

            //popup box noti off
            function popoff() {
                document.getElementById('noti_box').classList.add('d-none');
                document.getElementById('noti_box').classList.remove('d-flex');
            }

            //My post filter
            document.querySelectorAll('.history').forEach(btn => {
            btn.addEventListener('click', () => {
            const selectedType = btn.getAttribute('data-type');
                
            // Highlight active button
            document.querySelectorAll('.history').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // Show/hide posts
            document.querySelectorAll('.mppostBox').forEach(post => {
                const postType = post.getAttribute('data-source');
                post.style.display = (postType === selectedType) ? 'flex' : 'none';
                });

                });
            });

            // default to show "my" posts
            window.addEventListener('DOMContentLoaded', () => {
                document.querySelector('.history[data-type="my"]').click();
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


            // Updated deletePost function
            function deletePost(postId) {
                if (!postId) {
                    alert("Post ID is missing");
                    return;
                }
                
                if (confirm('Are you sure you want to delete this post?')) {
                    fetch('delete_post.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `id=${postId}`
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if(data.status === 'success') {
                            // Successful deletion
                            const postElement = document.querySelector(`[data-post-id="${postId}"]`);
                            if (postElement) {
                                postElement.remove();
                            }
                            alert('Post was deleted successfully!');
                        } else {
                            // Server returned error
                            alert('Error: ' + (data.message || 'Failed to delete post'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to complete deletion: ' + error.message);
                    });
                }
            }

            // Updated deleteReply function
            function deleteReply(replyId, postId) {
                if (!replyId) {
                    alert("Reply ID is missing");
                    return;
                }
                
                if (confirm('Are you sure you want to delete this reply?')) {
                    fetch('delete_reply.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `id=${replyId}`
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if(data.status === 'success') {
                            // Successful deletion
                            const replyElement = document.querySelector(`[data-reply-id="${replyId}"]`);
                            if (replyElement) {
                                replyElement.closest('.replyBox').remove();
                            }
                            
                            // Update reply count
                            const countElement = document.querySelector(`[data-post-id="${postId}"] .mpreplyBox div:first-child`);
                            if (countElement) {
                                countElement.textContent = parseInt(countElement.textContent) - 1;
                            }
                            
                            alert('Reply was deleted successfully!');
                        } else {
                            // Server returned error
                            alert('Error: ' + (data.message || 'Failed to delete reply'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to complete deletion: ' + error.message);
                    });
                }
            }

            // Event listeners
            document.addEventListener('click', function(e) {
                if (e.target.closest('.delete-post-btn')) {
                    const postId = e.target.closest('.delete-post-btn').getAttribute('data-post-id');
                    deletePost(postId);
                }
                
                if (e.target.closest('.delete-reply-btn')) {
                    const replyId = e.target.closest('.delete-reply-btn').getAttribute('data-reply-id');
                    const postId = e.target.closest('.delete-reply-btn').getAttribute('data-post-id');
                    deleteReply(replyId, postId);
                }
            });
        </script>    
</body>
</html>