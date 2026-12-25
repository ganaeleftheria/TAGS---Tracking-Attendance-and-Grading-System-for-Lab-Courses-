<?php
        session_start();

        require_once 'conn.php';

        if(ISSET($_POST['login'])){
                if($_POST['username'] != "" || $_POST['password'] != ""){
                        $username = $_POST['username'];

                        //$password = $_POST['password'];
                        $password = md5($_POST['password']);
						//echo $username."--".$password;
						//$sql = "SELECT * FROM `users` WHERE `username`=? AND `password`=? ";
						$sql = "SELECT * FROM `users` WHERE `username`=? AND `password`=? ";
                        //echo $sql;
						$query = $conn->prepare($sql);

						$query->execute(array($username,$password));
                        $row = $query->rowCount();
                        $fetch = $query->fetch();
                        if($row > 0) {
                                $_SESSION['user'] = $fetch['username'];
                                $_SESSION['role'] = $fetch['role'];

                                header("location: home.php");
                                
                                setcookie("remeber me", $fetch['username'], time() + (86400*30), "/");
                                exit();
                        } else{
                                echo 
								"
                                <script>alert('Invalid username or password')</script>
                                <script>window.location = 'index.php'</script>
								";
                        }
                }else{
                        echo "
                                <script>alert('Please complete the required field!')</script>
                                <script>window.location = 'index.php'</script>
                        ";
                }
        }

?>