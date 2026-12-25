<?php
        session_start();
        require_once 'conn.php';

        if(ISSET($_POST['register'])){
                if($_POST['firstname'] != "" && $_POST['lastname'] != "" && $_POST['username'] != "" && $_POST['password'] != "" && $_POST['role']!=""){
                        try{
                                $firstname = $_POST['firstname'];
                                $lastname = $_POST['lastname'];
                                $username = $_POST['username'];
								$role = $_POST['role'];
								$phone = $_POST['phone'];
                                // md5 encrypted
                                $password = md5($_POST['password']);
                                //$password = $_POST['password'];
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                $sql = "INSERT INTO `users` VALUES ('$username','$password','$role','$firstname', '$lastname','$phone')";
                                //echo $sql;
								$conn->exec($sql);
                        }catch(PDOException $e){
                                echo $e->getMessage();
                        }
                        $_SESSION['message']=array("text"=>"User successfully created.","alert"=>"info");
                        $conn = null;
                        header('location:index.php');
                }else{
                        echo "
                                <script>alert('Please fill up the required field!')</script>
                                <script>window.location = 'registration.php'</script>
                        ";
                }
        }
?>