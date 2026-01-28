<?php
session_start();
include_once "./db_connection.php";

// Check if user is logged in and is admin
if (!isset($_SESSION['id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.html");
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Panel</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="style.css">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="adminBox">
            <div class="sidebar" id="sidebar">
                <div class="sideToggle"><button class="toggle-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button> <h2>Admin Panel</h2></div>
                <a class="nav-link active" data-page="dashboard"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a>
                <a class="nav-link" data-page="users"><i class="fa-solid fa-users"></i><span>Manage Users</span></a>
                <a class="nav-link" data-page="posts"><i class="fa-solid fa-newspaper"></i><span>Manage Posts</span></a>
                <a class="nav-link" data-page="messages"><i class="fa-solid fa-envelope"></i><span>Messages</span></a>
                <a class="nav-link" data-page="settings"><i class="fa-solid fa-gear"></i><span>Settings</span></a>
            </div>

            <div class="main">
                <div class="header">
                <h1>StudentHub</h1>
                <h4>Admin</h4>
                </div>

                <div class="main-content" id="main-content">
                <!-- Content loads here -->
                </div>

                <div class="footer">
                &copy;  2025 Student Discussion Admin
                </div>
            </div>
    </div>

  <!-- Bootstrap JS and Custom JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>

        //Popup on and off
        function onPopup(){
            document.getElementById('updateform').addEventListener('submit', function (e) {
                e.preventDefault();
            });
            document.getElementById("popup").style.display="flex";
            document.getElementById("overlay").style.display="flex";
            body.style.overflow ="hidden";
        }

        function offPopup(){
            document.getElementById("popup").style.display="none";
            document.getElementById("overlay").style.display="none";
            body.style.overflow ="auto";
        }


    // sidebar
    const sidebar = document.getElementById("sidebar");

    function toggleSidebar() {
      sidebar.classList.toggle("close");
    }

    // Resize detection
    function handleResize() {
            if (window.innerWidth < 950) {
                sidebar.classList.add("close");
            } else {
                sidebar.classList.remove("close");
            }
        }

        window.addEventListener("resize", handleResize);
        handleResize();

    const pages = {
      dashboard: `
        <?php
                $sql1 = "
                SELECT 
                    (SELECT COUNT(*) FROM acc_users) AS total_users,
                    (SELECT COUNT(*) FROM post) AS total_posts,
                    (SELECT COUNT(*) FROM reply) AS total_replies
                ";
                $totals = $conn->query($sql1)->fetch_assoc();

                $total_users = $totals['total_users'];
                $total_posts = $totals['total_posts'];
                $total_replies = $totals['total_replies'];


                $sql_recent = "
                    (
                        SELECT acc_users.fname AS fname, acc_users.lname AS lname, 'Registered' AS action, '' AS content, acc_users.register_date AS activity_time
                        FROM acc_users
                    )
                    UNION ALL
                    (
                        SELECT acc_users.fname AS username, acc_users.lname AS lname, 'Created Post' AS action, post.caption AS content, post.created_at AS activity_time
                        FROM post
                        JOIN acc_users ON acc_users.id = post.au_id
                    )
                    UNION ALL
                    (
                        SELECT acc_users.fname AS username, acc_users.lname AS lname, 'Replied' AS action, reply.re_text AS content, reply.replied_at AS activity_time
                        FROM reply
                        JOIN acc_users ON acc_users.id = reply.user_id
                    )
                    ORDER BY activity_time DESC
                    LIMIT 7
                    ";

                    $result_recent = $conn->query($sql_recent);
        ?>

        <h2>Dashboard</h2>
        <!-- Cards Section -->
        <div class="dashboard-cards">
            <div class="dashboard-card">
                <h3>Total Users</h3>
                <p><?php echo $total_users ?></p>
            </div>
            <div class="dashboard-card">
                <h3>Total Posts</h3>
                <p><?php echo $total_posts ?></p>
            </div>
            <div class="dashboard-card">
                <h3>Total Comments</h3>
                <p><?php echo $total_replies ?></p>
            </div>
        </div>
        <!-- Responsive Table -->
                <div class="table-wrapper">
                    <h3 style="margin-bottom: 20px;">Recent Activity</h3>
                    <table>
                        <thead>
                        <tr>
                            <th>User</th>
                            <th>Action</th>
                            <th>Content</th>
                            <th>Time</th>
                            
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        if($result_recent->num_rows > 0){
                            while($row1 = $result_recent->fetch_assoc()){
                        ?>
                        <tr>
                            <td><?php echo $row1['fname'] ?> <?php echo $row1['lname'] ?></td>
                            <td><?php echo $row1['action'] ?></td>
                            <td><?= htmlspecialchars(shortText($row1['content'])) ?></td>
                            <td><?= timeAgo($row1['activity_time']) ?></td>
                            
                        </tr>
                        <?php
                                }
                            }

                                // Time function
                                function timeAgo($datetime) {
                                    $seconds = time() - strtotime($datetime);
                                    if ($seconds < 60) return $seconds . 's ago';
                                    if ($seconds < 3600) return floor($seconds / 60) . 'm ago';
                                    if ($seconds < 86400) return floor($seconds / 3600) . 'h ago';
                                    return floor($seconds / 86400) . 'd ago';
                                    }
                                
                                // content function
                                function shortText($text, $wordLimit = 5) {
                                    $words = explode(' ', strip_tags($text));
                                    if (count($words) <= $wordLimit) {
                                        return implode(' ', $words);
                                    }
                                    return implode(' ', array_slice($words, 0, $wordLimit)) . '...';
                                }
                                
                        ?> 
                        </tbody>
                    </table>
                </div>
      `,
      users: `
        <h2>Manage Users</h2>
        <div class="userFilter">
            <div class="ufBar">
                <div class="uFilter">
                    <div class="uText factive" data-topic="all">All Users</div>
                    <div class="uText" data-topic="active">Active</div>
                    <div class="uText" data-topic="suspended">Suspended</div>
                </div>
                <div class="uSearch">
                    <input type="text" id="usearchBox" placeholder="Search users.." class="usearchBox">
                </div>
            </div>
        </div>
            <div class="table-wrapper">
                <table >
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Posts</th>
                            <th>Join date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql2 = "SELECT
                                acc_users.id AS user_id, 
                                acc_users.fname AS fname,
                                acc_users.lname AS lname,
                                acc_users.email AS email,
                                acc_users.status AS acc_status,
                                DATE_FORMAT(acc_users.register_date, '%d/%m/%y') AS time_ago,
                                COUNT(DISTINCT post.id) AS post_count                                 
                            FROM 
                                acc_users
                            LEFT JOIN post ON post.au_id = acc_users.id
                            GROUP By 
                                acc_users.id
                            ORDER BY 
                                acc_users.id DESC";
                        $result2 = $conn->query($sql2);
                        if($result2->num_rows > 0){
                            while($row2 = $result2->fetch_assoc()){
                                $statusClass = ($row2['acc_status'] == 'active') ? 'btn-success' : 'btn-warning';                            
                        ?>
                        <tr class="userBox" data-topic="<?php echo strtolower($row2['acc_status']); ?>" data-userid="<?php echo $row2['user_id']; ?>">
                            <td><?php echo $row2['fname'] ?> <?php echo $row2['lname'] ?></td>
                            <td><?php echo $row2['email'] ?></td>
                            <td><?php echo $row2['post_count'] ?></td>
                            <td><?php echo $row2['time_ago'] ?></td>
                            <td>
                            <span class="badge <?php echo ($row2['acc_status'] === 'suspended') ? 'bg-warning' : 'bg-success'; ?>">
                                <?php echo $row2['acc_status'] ?>
                            </span>
                            </td>
                            <td class="action-buttons">
                                <button class="btn btn-sm btn-success activate-btn" 
                                        data-userid="<?php echo $row2['user_id']; ?>"
                                        <?php echo $row2['acc_status'] === 'active' ? 'disabled' : ''; ?>>
                                    Active
                                </button>
                                <button class="btn btn-sm btn-warning suspend-btn" 
                                        data-userid="<?php echo $row2['user_id']; ?>"
                                        <?php echo $row2['acc_status'] === 'suspended' ? 'disabled' : ''; ?>>
                                    Suspend
                                </button>
                                <button class="btn btn-sm btn-danger delete-btn" data-userid="<?php echo $row2['user_id']; ?>">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        <?php
                             }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
      `,
      posts: `

        <h2>Manage Posts</h2>
        <div class="management-tools">
            <div class="search-filter">
            <input type="text" id="postSearchBox" placeholder="Search posts..." class="search-input">
            <div class="filter-options">
                <span class="fText active" data-topic="All">All</span>
                <span class="fText" data-topic="General">General</span>
                <span class="fText" data-topic="Academic">Academic</span>
                <span class="fText" data-topic="Project">Project</span>
                <span class="fText" data-topic="Programming">Programming</span>
                <span class="fText" data-topic="Research">Research</span>
            </div>
            </div>
        </div>
        
        <div class="posts-list">
            <?php
            $sql3 = "SELECT 
                    post.id AS post_id,
                    post.caption AS caption,
                    post.p_topic AS topic,
                    post.p_text AS content,
                    DATE_FORMAT(post.created_at, '%d/%m/%y %H:%i') AS created_at,
                    acc_users.fname AS fname,
                    acc_users.lname AS lname,
                    (SELECT COUNT(*) FROM reply WHERE reply.post_id = post.id) AS reply_count
                    FROM post
                    JOIN acc_users ON post.au_id = acc_users.id
                    ORDER BY post.created_at DESC";
            $result3 = $conn->query($sql3);
            
            if($result3->num_rows > 0) {
            while($row3 = $result3->fetch_assoc()) {
            ?>
            <div class="post-card" data-topic="<?php echo $row3['topic']; ?>">
            <div class="post-header">
                <h3><?php echo htmlspecialchars($row3['caption']); ?></h3>
                <div class="post-meta">
                <span>By <?php echo $row3['fname'] . ' ' . $row3['lname']; ?></span>
                <span><?php echo $row3['created_at']; ?></span>
                <span class="topic-tag"><?php echo $row3['topic']; ?></span>
                <span><?php echo $row3['reply_count']; ?> replies</span>
                </div>
            </div>
            <div class="post-content"><?php echo htmlspecialchars($row3['content']); ?></div>
            <div class="post-actions">
                <button class="btn-edit" data-post-id="<?php echo $row3['post_id']; ?>">Edit</button>
                <button class="btn-delete" data-post-id="<?php echo $row3['post_id']; ?>">Delete</button>
                <button class="btn-view-replies" data-post-id="<?php echo $row3['post_id']; ?>">View Replies</button>
            </div>
            
            <div class="replies-container" id="replies-<?php echo $row3['post_id']; ?>" style="display: none;">
                <div class="replies-list">
                <?php
                $replySql = "SELECT 
                                reply.id AS reply_id,
                                reply.re_text AS content,
                                DATE_FORMAT(reply.replied_at, '%d/%m/%y %H:%i') AS replied_at,
                                acc_users.fname AS fname,
                                acc_users.lname AS lname
                                FROM reply
                                JOIN acc_users ON reply.user_id = acc_users.id
                                WHERE reply.post_id = ?
                                ORDER BY reply.replied_at DESC";
                $stmt = $conn->prepare($replySql);
                $stmt->bind_param("i", $row3['post_id']);
                $stmt->execute();
                $replyResult = $stmt->get_result();
                
                if($replyResult->num_rows > 0) {
                    while($reply = $replyResult->fetch_assoc()) {
                ?>
                <div class="reply-item">
                    <div class="reply-meta">
                    <span class="reply-author"><?php echo $reply['fname'] . ' ' . $reply['lname']; ?></span>
                    <span class="reply-date"><?php echo $reply['replied_at']; ?></span>
                    </div>
                    <div class="reply-content"><?php echo htmlspecialchars($reply['content']); ?></div>
                    <button class="btn-delete-reply" data-reply-id="<?php echo $reply['reply_id']; ?>">Delete</button>
                </div>
                <?php
                    }
                } else {
                    echo '<div class="no-replies">No replies yet</div>';
                }
                ?>
                </div>
            </div>
            </div>
            <?php
            }
            } else {
            echo '<div class="no-posts">No posts found</div>';
            }
            ?>
        </div>
        
        <!-- Edit Post Modal -->
        <div id="editPostModal" class="modal">
            <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h3>Edit Post</h3>
            <form id="editPostForm">
                <input type="hidden" id="editPostId">
                <div class="form-group">
                <label for="editPostCaption">Title/Caption</label>
                <input type="text" id="editPostCaption" required>
                </div>
                <div class="form-group">
                <label for="editPostTopic">Topic</label>
                <select id="editPostTopic" required>
                    <option value="General">General</option>
                    <option value="Academic">Academic</option>
                    <option value="Project">Project</option>
                    <option value="Programming">Programming</option>
                    <option value="Research">Research</option>
                </select>
                </div>
                <div class="form-group">
                <label for="editPostContent">Content</label>
                <textarea id="editPostContent" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn-save">Save Changes</button>
            </form>
            </div>
        </div>

      `,
      messages: `
        <h2>All Messages</h2>
                
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql4 = "SELECT id, fname, lname, email, message 
                            FROM contact_message 
                            ORDER BY id DESC";
                    $result4 = $conn->query($sql4);
                    
                    if($result4->num_rows > 0) {
                        while($row4 = $result4->fetch_assoc()) {
                            $shortMessage = strlen($row4['message']) > 50 ? 
                                substr($row4['message'], 0, 50) . '...' : 
                                $row4['message'];
                    ?>
                    <tr data-message-id="<?php echo $row4['id']; ?>">
                        <td><?php echo htmlspecialchars($row4['fname']); ?></td>
                        <td><?php echo htmlspecialchars($row4['lname']); ?></td>
                        <td><?php echo htmlspecialchars($row4['email']); ?></td>
                        <td style="white-space: pre-wrap; word-wrap: break-word; max-width: 300px;">
                        <?php echo htmlspecialchars($row4['message']); ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-danger delete-message-btn" 
                                    data-message-id="<?php echo $row4['id']; ?>">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center">No messages found</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
      `,
      settings: `
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Admin Settings</h2>
            <button class="btn btn-danger" onclick="logoutAdmin()">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </div>

        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h4>Admin Accounts</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Join Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT id, fname, lname, email, status, register_date 
                                            FROM acc_users 
                                            WHERE is_admin = 1
                                            ORDER BY register_date DESC";
                                    $result = $conn->query($sql);
                                    
                                    if($result->num_rows > 0) {
                                        while($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['fname'].' '.$row['lname']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td>
                                            <span class="badge <?php echo ($row['status'] === 'suspended') ? 'bg-warning' : 'bg-success'; ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($row['register_date'])); ?></td>
                                    </tr>
                                    <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="text-center">No admin accounts found</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h4>My Profile</h4>
                    </div>
                    <div class="card-body">
                        <form id="adminProfileForm">
                            <?php
                            $admin_id = $_SESSION['id'];
                            $sql = "SELECT fname, lname, email FROM acc_users WHERE id = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("i", $admin_id);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $admin = $result->fetch_assoc();
                            ?>
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" id="adminFname" value="<?php echo htmlspecialchars($admin['fname']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="adminLname" value="<?php echo htmlspecialchars($admin['lname']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="adminEmail" value="<?php echo htmlspecialchars($admin['email']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password (leave blank to keep current)</label>
                                <input type="password" class="form-control" id="adminPassword">
                            </div>
                            <button type="button" class="btn btn-primary" onclick="updateAdminProfile()">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h4>Create New Admin</h4>
                    </div>
                    <div class="card-body">
                        <form id="newAdminForm">
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" id="newAdminFname" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="newAdminLname" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="newAdminEmail" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password (min 8 characters)</label>
                                <input type="password" class="form-control" id="newAdminPassword" minlength="8" required>
                            </div>
                            <button type="button" class="btn btn-success" onclick="createNewAdmin()">
                                <i class="fas fa-user-plus"></i> Create Admin
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    `
    };

    


    function filterUsers() {
      const searchInput = document.getElementById('usearchBox');
      const keyword = searchInput.value.toLowerCase();
      const activeFilter = document.querySelector('.uText.factive').dataset.topic;
      const allUsers = document.querySelectorAll('.userBox');
      
      allUsers.forEach(user => {
        const userStatus = user.getAttribute('data-topic');
        const content = user.innerText.toLowerCase();
        
        const matchesStatus = (activeFilter === 'all' || userStatus === activeFilter);
        const matchesSearch = content.includes(keyword);
        
        user.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
      });
    }

    function loadPage(page) {
      document.getElementById("main-content").innerHTML = pages[page] || "<p>Page not found.</p>";
      if (page === 'users') {
        setTimeout(() => {
          setupUserFilters();
          setupUserActions();
        }, 10);
      }
    }

    function setupUserFilters() {
      const searchInput = document.getElementById('usearchBox');
      const filterButtons = document.querySelectorAll('.uText');
      
      filterButtons.forEach(button => {
        button.addEventListener('click', () => {
          filterButtons.forEach(btn => btn.classList.remove('factive'));
          button.classList.add('factive');
          filterUsers();
        });
      });

      searchInput.addEventListener('input', filterUsers);
    }

    function setupUserActions() {
      // Remove any existing listeners
      document.querySelectorAll('.activate-btn, .suspend-btn, .delete-btn').forEach(btn => {
        btn.replaceWith(btn.cloneNode(true));
      });

      // Add new single listener
      document.addEventListener('click', function(e) {
        const btn = e.target;
        const userId = btn.dataset.userid;
        
        if (btn.classList.contains('activate-btn')) {
          updateUserStatus(userId, 'active');
        } else if (btn.classList.contains('suspend-btn')) {
          updateUserStatus(userId, 'suspended');
        } else if (btn.classList.contains('delete-btn')) {
          if (confirm('Are you sure you want to delete this user?')) {
            deleteUser(userId);
          }
        }
      });
    }

    function updateUserStatus(userId, status) {
      fetch('update_user_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: userId, status: status })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          updateUserRowUI(userId, status);
        } else {
          throw new Error(data.error || 'Update failed');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert(error.message);
      });
    }

    function updateUserRowUI(userId, status) {
      const row = document.querySelector(`tr[data-userid="${userId}"]`);
      if (row) {
        // Update status badge
        const statusBadge = row.querySelector('.badge');
        statusBadge.className = status === 'active' ? 'badge bg-success' : 'badge bg-warning';
        statusBadge.textContent = status;
        
        // Update data attribute
        row.setAttribute('data-topic', status);
        
        // Toggle buttons
        row.querySelector('.activate-btn').disabled = status === 'active';
        row.querySelector('.suspend-btn').disabled = status === 'suspended';
        
        // Reapply filters if needed
        if (document.querySelector('.uText.factive').dataset.topic !== 'all') {
          filterUsers();
        }
      }
    }

    function deleteUser(userId) {
    if (confirm("Delete this user and all their posts?")) {
        fetch('delete_user.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `user_id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("User deleted!");
                document.querySelector(`tr[data-userid="${userId}"]`).remove();
            } else {
                alert("Error: " + (data.error || "Could not delete"));
            }
        });
    }
    }

    // Initialize
    document.querySelectorAll(".nav-link").forEach(link => {
      link.addEventListener("click", function() {
        document.querySelectorAll(".nav-link").forEach(l => l.classList.remove("active"));
        this.classList.add("active");
        loadPage(this.getAttribute("data-page"));
      });
    });

    loadPage("dashboard");


        function setupPostManagement() {
    // Filter and search functionality
    const searchInput = document.getElementById('postSearchBox');
    const filterButtons = document.querySelectorAll('.fText');
    const allPosts = document.querySelectorAll('.post-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
        filterButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
        filterPosts();
        });
    });
    
    searchInput.addEventListener('input', filterPosts);
    
    function filterPosts() {
        const keyword = searchInput.value.toLowerCase();
        const selectedTopic = document.querySelector('.fText.active').dataset.topic;
        
        allPosts.forEach(post => {
        const postTopic = post.getAttribute('data-topic');
        const postText = post.innerText.toLowerCase();
        
        const matchesTopic = selectedTopic === 'All' || postTopic === selectedTopic;
        const matchesSearch = postText.includes(keyword);
        
        post.style.display = matchesTopic && matchesSearch ? 'block' : 'none';
        });
    }
    
    // View replies toggle
    document.querySelectorAll('.btn-view-replies').forEach(button => {
        button.addEventListener('click', function() {
        const postId = this.getAttribute('data-post-id');
        const repliesContainer = document.getElementById(`replies-${postId}`);
        const isVisible = repliesContainer.style.display === 'block';
        
        repliesContainer.style.display = isVisible ? 'none' : 'block';
        this.textContent = isVisible ? 'View Replies' : 'Hide Replies';
        });
    });
    
    // Edit post modal
    const editModal = document.getElementById('editPostModal');
    const closeModal = document.querySelector('.close-modal');
    
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
        const postId = this.getAttribute('data-post-id');
        const postCard = this.closest('.post-card');
        
        document.getElementById('editPostId').value = postId;
        document.getElementById('editPostCaption').value = postCard.querySelector('h3').textContent;
        document.getElementById('editPostTopic').value = postCard.querySelector('.topic-tag').textContent;
        document.getElementById('editPostContent').value = postCard.querySelector('.post-content').textContent;
        
        editModal.style.display = 'block';
        });
    });
    
    closeModal.addEventListener('click', () => {
        editModal.style.display = 'none';
    });
    
    // Save edited post
    document.getElementById('editPostForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const postId = document.getElementById('editPostId').value;
        const caption = document.getElementById('editPostCaption').value;
        const topic = document.getElementById('editPostTopic').value;
        const content = document.getElementById('editPostContent').value;
        
        fetch('update_post.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id=${postId}&caption=${encodeURIComponent(caption)}&topic=${encodeURIComponent(topic)}&content=${encodeURIComponent(content)}`
        })
        .then(response => response.json())
        .then(data => {
        if(data.status === 'success') {
            const postCard = document.querySelector(`.btn-edit[data-post-id="${postId}"]`).closest('.post-card');
            postCard.querySelector('h3').textContent = caption;
            postCard.querySelector('.topic-tag').textContent = topic;
            postCard.querySelector('.post-content').textContent = content;
            postCard.setAttribute('data-topic', topic);
            
            editModal.style.display = 'none';
            alert('Post updated successfully!');
        } else {
            alert('Error: ' + data.message);
        }
        });
    });
    
    // Delete post
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
        if(confirm('Are you sure you want to delete this post and all its replies?')) {
            const postId = this.getAttribute('data-post-id');
            
            fetch('delete_post.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${postId}`
            })
            .then(response => response.json())
            .then(data => {
            if(data.status === 'success') {
                this.closest('.post-card').remove();
                alert('Post deleted successfully!');
            } else {
                alert('Error: ' + data.message);
            }
            });
        }
        });
    });
    
    // Delete reply
    document.addEventListener('click', function(e) {
        if(e.target && e.target.classList.contains('btn-delete-reply')) {
        if(confirm('Are you sure you want to delete this reply?')) {
            const replyId = e.target.getAttribute('data-reply-id');
            
            fetch('delete_reply.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `id=${replyId}`
            })
            .then(response => response.json())
            .then(data => {
            if(data.status === 'success') {
                e.target.closest('.reply-item').remove();
                alert('Reply deleted successfully!');
            } else {
                alert('Error: ' + data.message);
            }
            });
        }
        }
    });
    }


    // Delete message
    function setupMessageDeletion() {
        document.querySelectorAll('.delete-message-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const messageId = this.getAttribute('data-message-id');
                if(confirm('Are you sure you want to delete this message?')) {
                    fetch('delete_message.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: `id=${messageId}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            document.querySelector(`tr[data-message-id="${messageId}"]`).remove();
                            alert('Message deleted successfully!');
                        } else {
                            alert('Error: ' + (data.error || 'Could not delete message'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while deleting the message');
                    });
                }
            });
        });
    }

        function updateAdminProfile() {
        const fname = document.getElementById('adminFname').value;
        const lname = document.getElementById('adminLname').value;
        const email = document.getElementById('adminEmail').value;
        const password = document.getElementById('adminPassword').value;
        
        fetch('update_admin_profile.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                fname: fname,
                lname: lname,
                email: email,
                password: password
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('Profile updated successfully!');
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating profile');
        });
    }

    function logoutAdmin() {
        fetch('logout.php', {
            method: 'POST'
        })
        .then(response => {
            if(response.ok) {
                window.location.href = 'login.html';
            }
        });
    }

    function createNewAdmin() {
        const fname = document.getElementById('newAdminFname').value;
        const lname = document.getElementById('newAdminLname').value;
        const email = document.getElementById('newAdminEmail').value;
        const password = document.getElementById('newAdminPassword').value;
        
        if(!fname || !lname || !email || !password) {
            alert('Please fill all fields');
            return;
        }
        
        fetch('create_admin.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                fname: fname,
                lname: lname,
                email: email,
                password: password
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                alert('New admin created successfully!');
                document.getElementById('newAdminForm').reset();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while creating admin');
        });
    }

    // Update your loadPage function to include setupPostManagement
    function loadPage(page) {
    document.getElementById("main-content").innerHTML = pages[page] || "<p>Page not found.</p>";
    
    if (page === 'users') {
        setTimeout(() => {
            setupUserFilters();
            setupUserActions();
        }, 10);
    }
    
    if (page === 'posts') {
        setTimeout(() => {
            setupPostManagement();
        }, 10);
    }
    
    if (page === 'messages') {
        setTimeout(() => {
            setupMessageDeletion();
        }, 10);
    }

    if (page === 'settings') {
        setTimeout(() => {
            // Initialize any settings page specific functionality
            document.getElementById('adminProfileForm').addEventListener('submit', function(e) {
                e.preventDefault();
                updateAdminProfile();
            });
            
            document.getElementById('newAdminForm').addEventListener('submit', function(e) {
                e.preventDefault();
                createNewAdmin();
            });
        }, 10);
    }
}

  </script>

</body>
</html>
