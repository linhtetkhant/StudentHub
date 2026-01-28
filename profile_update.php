<?php
include_once 'db_connection.php';
session_start();
$update_id= $_SESSION['id'];
$query= "Select * from acc_users where id =$update_id";
$result= $conn->query($query);
$row= $result->fetch_assoc();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body style="background-color: #F2F4F7;">
    <div class="alert d-none justify-content-between align-items-center" id="noti_box">
        <div class="noti_text">Something is wrong</div>
        <button class="btn btn-primary" onclick="popoff()">OK</button>
    </div>
    <div class="container" style="height: 100vh;">
        <div class="row d-flex  justify-content-center">
            <div class="col-12  mt-3 d-flex justify-content-center align-items-center">
                <div>
                    <h1 style="color: black;">StudentHub</h1>
                    <p class="">
                        "Share knowledge, ask questions, and build community."
                    </p>
                </div>
            </div>
            <div class=" col-12 shadow-lg py-4 px-5 rounded-3" style="width:440px; height:580px; background-color: white;">
                <div class="mb-3"><a href="./index.php" style="font-size: 14px; cursor:pointer; text-decoration:none; color:black;" class="d-flex align-items-center gap-2"><i class="fa-solid fa-arrow-left-long"></i>Back</a></div>
                <div class=" mb-3">
                    <h3>Your <span style="color: black;">Profile</span></h3>
                </div>
                <form action="" class="" id="updateform" >
                    <div class="form-group mb-3">
                        <label for="fname">First Name</label>
                        <input type="text" class="form-control" id="fname" name="fname" value="<?php echo $row['fname'] ?>" >
                    </div>
                    <div class="form-group mb-3">
                        <label for="lname">Last Name</label>
                        <input type="text" class="form-control" id="lname" name="lname" value="<?php echo $row['lname'] ?>">
                    </div>
                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo $row['email'] ?>">
                    </div>
                    <div class="form-group mb-3">
                        <label for="password">Current Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter current password to update profile">
                    </div>
                    <div class="form-group mb-3">
                        <label for="npassword">New Password</label>
                        <input type="password" class="form-control" id="npassword" name="npassword">
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <button class="btn btn-dark w-100 fs-5 fw-bold" onclick="update()">Update Profile</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
    <script>
        function popoff() {
            document.getElementById('noti_box').classList.add('d-none');
            document.getElementById('noti_box').classList.remove('d-flex');
        }

        function update() {
            document.getElementById('updateform').addEventListener('submit', function (e) {
                e.preventDefault();
            });
            let fname = document.getElementById('fname').value;
            let lname = document.getElementById('lname').value;
            let email = document.getElementById('email').value;
            let password = document.getElementById('password').value;
            let npassword = document.getElementById('npassword').value;

            if (password == '') {
                document.getElementById('noti_box').classList.remove('d-none');
                document.getElementById('noti_box').classList.add('d-flex');
                document.getElementById('noti_box').classList.add('alert-warning');
                document.querySelector('.noti_text').innerText = 'Please fill current password';
                return
            } else {
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        let data = JSON.parse(this.responseText);
                        if (data.status == 'success') {
                            document.getElementById('noti_box').classList.remove('d-none');
                            document.getElementById('noti_box').classList.add('d-flex');
                            document.getElementById('noti_box').classList.add('alert-success');
                            document.querySelector('.noti_text').innerText = data.message;
                            location.href = './index.php';
                        } else {
                            document.getElementById('noti_box').classList.remove('d-none');
                            document.getElementById('noti_box').classList.add('d-flex');
                            document.getElementById('noti_box').classList.add('alert-danger');
                            document.querySelector('.noti_text').innerText = data.message;
                        }
                    }
                };
                let url = `profile_update_logic.php?fname=${fname}&lname=${lname}&email=${email}&password=${password}&npassword=${npassword}`;
                xmlhttp.open("GET", url, true);
                xmlhttp.send();
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>